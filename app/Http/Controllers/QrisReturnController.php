<?php

namespace App\Http\Controllers;

use App\Models\{Order, SellerOrder, QrisReturn, AdminActivityLog, Product, InventoryMovement};
use App\Services\CommissionService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{DB, Storage};
use Illuminate\Validation\ValidationException;

class QrisReturnController extends Controller
{
    private function admin(): void { abort_unless(auth()->user()?->role === 'admin', 403); }
    private function seller(SellerOrder $o): void { abort_unless(auth()->user()?->role === 'seller' && (int) auth()->user()->store?->id === (int) $o->store_id, 404); }
    private function owner(SellerOrder $o): void { abort_unless((int) $o->order?->user_id === (int) auth()->id(), 404); }

    private function lockedCase(QrisReturn $case): array
    {
        $initial = $case->sellerOrder;
        $parent = Order::whereKey($initial->order_id)->lockForUpdate()->firstOrFail();
        $o = SellerOrder::whereKey($initial->id)->lockForUpdate()->firstOrFail();
        $c = QrisReturn::whereKey($case->id)->lockForUpdate()->firstOrFail();
        return [$parent, $o, $c];
    }

    public function create(Request $r, SellerOrder $sellerOrder)
    {
        $this->owner($sellerOrder);
        $d = $r->validate([
            'reason_type'=>'required|in:damaged,wrong,missing,not_received,cancel,other',
            'reason'=>'required|string|min:10|max:2000',
            'evidence'=>'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
            'bank'=>'required|string|max:80','account'=>'required|string|regex:/^[0-9]{5,40}$/','holder'=>'required|string|max:120',
        ]);
        $path = $r->file('evidence')?->store('return-proofs','local');
        abort_if($r->hasFile('evidence') && !$path, 500, 'Foto gagal disimpan.');
        try {
            DB::transaction(function() use($sellerOrder,$d,$path) {
                $parent=Order::whereKey($sellerOrder->order_id)->lockForUpdate()->firstOrFail();
                $o=SellerOrder::whereKey($sellerOrder->id)->lockForUpdate()->firstOrFail();
                $this->owner($o);
                abort_unless($parent->manualQris?->status==='paid' && $parent->payment_status==='paid'
                    && in_array($o->status,['processing','shipped','completed'])
                    && (!$o->completed_at || $o->completed_at->gt(now()->subDays(7)))
                    && !$o->hasActiveDispute() && !$o->payoutItem()->exists(),409,
                    'Pengajuan tidak tersedia. Hubungi Admin untuk kasus di luar periode.');
                $o->returns()->create([
                    'reason_type'=>$d['reason_type'],'reason'=>$d['reason'],'evidence'=>$path,'status'=>'open',
                    'refund_destination'=>['bank'=>$d['bank'],'account'=>$d['account'],'holder'=>$d['holder']],
                ]);
                app(CommissionService::class)->hold($o);
            },3);
        } catch (\Throwable $e) { if($path) Storage::disk('local')->delete($path); throw $e; }
        return back()->with('success','Pengajuan diterima. Dana pesanan toko ditahan.');
    }

    public function respond(Request $r,QrisReturn $case)
    {
        $this->seller($case->sellerOrder);
        $d=$r->validate(['decision'=>'required|in:agree,disagree,replacement,return_required','response'=>'required|string|min:10|max:2000']);
        DB::transaction(function() use($case,$d) {
            [, $o, $c]=$this->lockedCase($case); $this->seller($o);
            abort_unless(in_array($c->status,['open','reviewing']),409);
            abort_if($d['decision']==='return_required' && $o->status==='processing',422,'Barang belum dikirim; tidak memerlukan retur fisik.');
            $c->update(['status'=>'reviewing','seller_decision'=>$d['decision'],'seller_response'=>$d['response']]);
            $o->store()->update(['last_activity_at'=>now()]);
        },3);
        return back()->with('success','Tanggapan disimpan.');
    }

    public function returnShipping(Request $r,QrisReturn $case)
    {
        $this->owner($case->sellerOrder);
        $d=$r->validate(['tracking'=>'required|string|max:160','proof'=>'required|image|mimes:jpg,jpeg,png,webp|max:4096']);
        $path=$r->file('proof')->store('return-shipping','local'); abort_unless($path,500);
        try {
            DB::transaction(function()use($case,$d,$path){
                [, $o,$c]=$this->lockedCase($case); $this->owner($o);
                abort_unless($c->status==='reviewing' && $c->seller_decision==='return_required' && !$c->return_received_at,409);
                $c->update(['return_tracking'=>$d['tracking'],'return_proof'=>$path]);
            },3);
        }catch(\Throwable $e){Storage::disk('local')->delete($path);throw $e;}
        return back()->with('success','Bukti pengiriman retur tersimpan.');
    }

    public function returnReceived(Request $r,QrisReturn $case)
    {
        $this->seller($case->sellerOrder);$r->validate(['confirmed'=>'accepted']);
        DB::transaction(function()use($case){[, $o,$c]=$this->lockedCase($case);$this->seller($o);
            abort_unless($c->status==='reviewing' && $c->seller_decision==='return_required' && $c->return_tracking && $c->return_proof && !$c->return_received_at,409);
            $c->update(['return_received_at'=>now()]);$o->store()->update(['last_activity_at'=>now()]);
        },3);
        return back()->with('success','Penerimaan barang retur dicatat.');
    }

    public function index()
    {
        $this->admin();
        $cases=QrisReturn::with('sellerOrder.items','sellerOrder.commissions')
            ->orderByRaw("CASE WHEN status IN ('open','reviewing','approved_refund') THEN 0 ELSE 1 END")
            ->latest()->paginate(15);
        return view('admin.finance.returns',compact('cases'));
    }

    public function file(QrisReturn $case,string $kind)
    {
        $o=$case->sellerOrder;
        $admin=request()->routeIs('admin.*') && auth()->user()?->role==='admin';
        $buyer=(int)$o->order?->user_id===(int)auth()->id();
        $seller=auth()->user()?->role==='seller' && (int)auth()->user()->store?->id===(int)$o->store_id;
        abort_unless($admin||$buyer||($seller&&in_array($kind,['evidence','return'])),404);
        $path=match($kind){'evidence'=>$case->evidence,'refund'=>$case->refund_proof,'return'=>$case->return_proof,default=>null};
        abort_unless($path&&Storage::disk('local')->exists($path),404);
        if($admin) AdminActivityLog::record('return_file_viewed',auth()->id(),$o->store_id,'Bukti kasus retur diperiksa.',['case_id'=>$case->id,'kind'=>$kind]);
        return Storage::disk('local')->response($path,null,['Cache-Control'=>'private, no-store','X-Content-Type-Options'=>'nosniff'],'inline');
    }

    // Determine refund amounts from immutable order snapshots and current unrefunded commission balances.
    private function plan(SellerOrder $o,array $items,int $shipping):array
    {
        $lines=[];$total=0;$commissions=$o->commissions()->lockForUpdate()->get()->keyBy('order_item_id');
        abort_unless($commissions->isNotEmpty(),409,'Catatan komisi tidak tersedia. Rekonsiliasi dahulu.');
        foreach($items as $id=>$amount){
            $amount=(int)$amount;if(!$amount)continue;
            $pc=$commissions->get($id);
            if(!$pc||$amount>(float)$pc->product_subtotal||$pc->status==='reversed')
                throw ValidationException::withMessages(['items'=>'Nominal refund melebihi nilai produk tersisa.']);
            $new=(float)$pc->product_subtotal-$amount;
            $calc=app(CommissionService::class)->calculate($new,(float)$pc->commission_rate);
            $lines[]=['item_id'=>(int)$id,'amount'=>$amount,'commission_reversed'=>round((float)$pc->commission_amount-$calc['commission_amount'],2)];
            $total+=$amount;
        }
        $shippingLeft=(float)$o->shipping_cost-(float)$o->returns()->where('status','refunded')->sum('shipping_refund');
        if($shipping>$shippingLeft) throw ValidationException::withMessages(['shipping'=>'Refund ongkir melebihi sisa ongkir.']);
        if($o->status==='processing' && ($total!=(float)$commissions->sum('product_subtotal') || $shipping!=$shippingLeft))
            throw ValidationException::withMessages(['items'=>'Pembatalan sebelum pengiriman harus mengembalikan seluruh nilai pesanan toko, termasuk ongkir.']);
        $total+=$shipping;
        if($total<=0)throw ValidationException::withMessages(['items'=>'Nominal refund harus lebih dari nol.']);
        return [$lines,$total,$commissions];
    }

    public function resolve(Request $r,QrisReturn $case)
    {
        $this->admin();
        $d=$r->validate([
            'decision'=>'required|in:approve_refund,refund,close',
            'note'=>'required|string|min:10|max:2000',
            'items'=>'nullable|array','items.*'=>'nullable|integer|min:0', 'shipping'=>'nullable|integer|min:0',
            'reference'=>'required_if:decision,refund|nullable|string|max:160',
            'amount'=>'required_if:decision,refund|nullable|numeric|min:1',
            'proof'=>'required_if:decision,refund|nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
            'confirmed'=>'accepted',
        ]);
        $path=$d['decision']==='refund'?$r->file('proof')?->store('refund-proofs','local'):null;
        abort_if($d['decision']==='refund'&&!$path,500,'Bukti transfer gagal disimpan.');
        try {
            DB::transaction(function()use($case,$d,$path){
                [$parent,$o,$c]=$this->lockedCase($case);
                abort_unless(in_array($c->status,['open','reviewing','approved_refund']) && $parent->payment_status==='paid' && !$o->payoutItem()->exists(),409);
                if($d['decision']==='close'){
                    // An approved refund must not be closed after a bank transfer has been initiated.
                    $c->update(['status'=>'closed','admin_note'=>$d['note'],'resolved_at'=>now(),'refund_total'=>0,'shipping_refund'=>0,'refund_items'=>null]);
                    app(CommissionService::class)->releaseHold($o);
                } elseif($d['decision']==='approve_refund'){
                    abort_unless(in_array($c->status,['open','reviewing']),409);
                    if($c->seller_decision==='return_required' && !$c->return_received_at)
                        throw ValidationException::withMessages(['decision'=>'Retur fisik belum dikonfirmasi Seller. Selesaikan terlebih dahulu atau mediasi keputusan Seller.']);
                    $shipping=(int)($d['shipping']??0);
                    [$lines,$total]=$this->plan($o,$d['items']??[],$shipping);
                    $c->update(['status'=>'approved_refund','admin_note'=>$d['note'],'refund_items'=>$lines,'shipping_refund'=>$shipping,'refund_total'=>$total]);
                }else{
                    abort_unless($c->status==='approved_refund',409,'Tetapkan nominal refund terlebih dahulu.');
                    $items=collect($c->refund_items??[])->pluck('amount','item_id')->all();
                    $shipping=(int)$c->shipping_refund;
                    [$lines,$total,$commissions]=$this->plan($o,$items,$shipping);
                    if(round((float)$d['amount'],2)!==round((float)$total,2) || round((float)$c->refund_total,2)!==round((float)$total,2))
                        throw ValidationException::withMessages(['amount'=>'Nominal transfer harus sesuai rencana refund yang disetujui.']);
                    $ref=trim($d['reference']);
                    if(QrisReturn::where('refund_reference',$ref)->exists())throw ValidationException::withMessages(['reference'=>'Referensi refund telah digunakan.']);
                    foreach($lines as $line){
                        $pc=$commissions->get($line['item_id']);
                        $new=(float)$pc->product_subtotal-$line['amount'];
                        $calc=app(CommissionService::class)->calculate($new,(float)$pc->commission_rate);
                        $pc->update(['product_subtotal'=>$new,'commission_amount'=>$calc['commission_amount'],'seller_net_amount'=>$calc['seller_net_amount'],
                            'status'=>$new==0?'reversed':'held','reversed_at'=>$new==0?now():null,'reversal_reason'=>$new==0?$d['note']:null]);
                    }
                    $c->update(['status'=>'refunded','admin_note'=>$c->admin_note.' | Transfer: '.$d['note'],'refund_items'=>$lines,'shipping_refund'=>$shipping,'refund_total'=>$total,'refund_reference'=>$ref,'refund_proof'=>$path,'resolved_at'=>now()]);
                    $o->update(['commission_total'=>$o->commissions()->sum('commission_amount'),'seller_net_total'=>$o->commissions()->sum('seller_net_amount')]);
                    if((float)$o->commissions()->sum('product_subtotal')===0.0 && (float)$o->shipping_cost-(float)$o->returns()->where('status','refunded')->sum('shipping_refund')===0.0){
                        if($o->status==='processing'){
                            foreach($o->items()->orderBy('product_id')->get() as $i){
                                Product::whereKey($i->product_id)->increment('stock',$i->quantity);
                                InventoryMovement::create(['product_id'=>$i->product_id,'type'=>'in','quantity'=>$i->quantity,'reference'=>$o->order_number,'notes'=>'Refund penuh sebelum pengiriman']);
                            }
                        }
                        $o->statusHistories()->create(['changed_by'=>auth()->id(),'old_status'=>$o->status,'new_status'=>'refunded','actor_type'=>'admin','description'=>'Refund penuh toko terkonfirmasi.']);
                        $o->update(['status'=>'refunded']);$o->shipment?->update(['status'=>'refunded']);
                    }else{app(CommissionService::class)->releaseHold($o);}
                    if(!$parent->sellerOrders()->whereNotIn('status',['refunded','completed'])->exists())
                        $parent->update(['status'=>$parent->sellerOrders()->where('status','!=','refunded')->exists()?'completed':'refunded']);
                    if(!$parent->sellerOrders()->where('status','!=','refunded')->exists()){
                        $parent->update(['payment_status'=>'refunded']);$parent->payment()->update(['status'=>'refund']);
                    }
                }
                AdminActivityLog::record('return_'.$d['decision'],auth()->id(),$o->store_id,$d['note'],['case_id'=>$c->id,'refund_total'=>$c->refund_total]);
            },3);
        }catch(\Throwable $e){if($path)Storage::disk('local')->delete($path);throw $e;}
        return back()->with('success',$d['decision']==='approve_refund'?'Rencana refund terkunci. Lakukan transfer sesuai nominal, lalu catat bukti.':'Keputusan retur tersimpan.');
    }
}
