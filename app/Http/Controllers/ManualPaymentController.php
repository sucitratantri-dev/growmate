<?php
namespace App\Http\Controllers;
use App\Models\{Order,ManualQrisPayment,Product,InventoryMovement,AdminActivityLog};
use App\Services\CommissionService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{DB,Storage};
use Illuminate\Validation\ValidationException;
class ManualPaymentController extends Controller {
 private function admin(){abort_unless(auth()->user()?->role==='admin',403);}
 private function owner(Order $o){abort_unless((int)$o->user_id===(int)auth()->id(),404);}
 public function index(){ $this->admin();$settings=DB::table('qris_settings')->where('id',1)->first();$filter=request()->validate(['status'=>'nullable|in:all,review,expired,pending,rejected,paid,cancelled'])['status']??'all';$payments=ManualQrisPayment::with('order')->when($filter==='expired',fn($q)=>$q->whereIn('status',['pending','rejected'])->where('deadline','<=',now()))->when(!in_array($filter,['all','expired']),fn($q)=>$q->where('status',$filter))->orderByRaw("CASE WHEN status='review' THEN 0 WHEN status IN ('pending','rejected') THEN 1 ELSE 2 END")->latest()->paginate(20)->withQueryString();return view('admin.finance.payments',compact('settings','payments','filter')); }
 public function settings(Request $r){$this->admin();$d=$r->validate(['merchant'=>'required|string|max:160','image'=>'required|image|mimes:png,jpg,jpeg,webp|max:4096']);$path=$r->file('image')->store('manual-qris','local');abort_unless($path,500);DB::transaction(function()use($path,$d){DB::table('qris_settings')->where('id',1)->update(['image'=>$path,'merchant'=>$d['merchant'],'updated_at'=>now()]);AdminActivityLog::record('qris_settings',auth()->id(),null,'Gambar QRIS diperbarui.');});return back()->with('success','QRIS tersimpan. Pesanan lama tetap menggunakan QRIS saat checkout.');}
 public function qr(Order $order){$this->owner($order);return $this->file($order->manualQris?->qris_image);}
 public function adminQr(){$this->admin();return $this->file(DB::table('qris_settings')->where('id',1)->value('image'));}
 private function file($path)
{
    $disk = Storage::disk('local');

    abort_unless(
        $path && $disk->exists($path),
        404,
        'Gambar tidak ditemukan.'
    );

    $absolutePath = $disk->path($path);

    $info = @getimagesize($absolutePath);

    abort_unless(
        $info && in_array(
            $info['mime'],
            ['image/jpeg', 'image/png', 'image/webp'],
            true
        ),
        415,
        'Format gambar tidak valid.'
    );

    return response()->stream(function () use ($absolutePath) {
        while (ob_get_level() > 0) {
            if (!@ob_end_clean()) {
                break;
            }
        }

        readfile($absolutePath);
    }, 200, [
        'Content-Type' => $info['mime'],
        'Content-Disposition' => 'inline',
        'Cache-Control' => 'private, no-store',
        'X-Content-Type-Options' => 'nosniff',
    ]);
}
public function proof(Order $order){if(request()->routeIs('admin.*')){$this->admin();AdminActivityLog::record('qris_proof_viewed',auth()->id(),null,'Bukti pembayaran diperiksa.',['order_id'=>$order->id]);}else $this->owner($order);return $this->file($order->manualQris?->proof);}
 public function submit(Request $r,Order $order){$this->owner($order);$d=$r->validate(['proof'=>'required|image|mimes:jpg,jpeg,png,webp|max:4096','reference'=>'required|string|max:160']);$hash=hash_file('sha256',$r->file('proof')->getRealPath());$path=$r->file('proof')->store('payment-proofs','local');abort_unless($path,500);try{DB::transaction(function()use($order,$d,$path,$hash){$o=Order::whereKey($order->id)->lockForUpdate()->firstOrFail();$this->owner($o);$p=$o->manualQris()->lockForUpdate()->firstOrFail();abort_unless($o->payment_status==='pending' && in_array($p->status,['pending','rejected']),409);if(ManualQrisPayment::where('proof_hash',$hash)->where('id','!=',$p->id)->exists())throw ValidationException::withMessages(['proof'=>'Bukti ini sudah digunakan. Hubungi Admin.']);$p->update(['proof'=>$path,'proof_hash'=>$hash,'buyer_reference'=>$d['reference'],'status'=>'review']);});}catch(\Throwable $e){Storage::disk('local')->delete($path);throw $e;}return back()->with('success','Bukti dikirim. Admin akan mencocokkan penerimaan dana.');}
 public function review(Request $r,Order $order){$this->admin();$d=$r->validate(['decision'=>'required|in:approve,reject,cancel','note'=>'required|string|min:5|max:1000','received'=>'required_if:decision,approve|nullable|numeric|min:0','bank_reference'=>'required_if:decision,approve|nullable|string|max:160','confirmed'=>'accepted']);DB::transaction(function()use($order,$d){$o=Order::whereKey($order->id)->lockForUpdate()->firstOrFail();$p=$o->manualQris()->lockForUpdate()->firstOrFail();abort_unless($o->payment_status==='pending' && in_array($p->status,['pending','review','rejected']),409);$data=['note'=>$d['note'],'reviewed_by'=>auth()->id()];if($d['decision']==='approve'){abort_unless($p->status==='review' && $p->proof,409);if(round((float)$d['received'],2)!==round((float)$o->total,2))throw ValidationException::withMessages(['received'=>'Nominal harus sama dengan total pesanan. Rekonsiliasi selisih dahulu.']);$ref=trim($d['bank_reference']);if(ManualQrisPayment::where('bank_reference',$ref)->exists())throw ValidationException::withMessages(['bank_reference'=>'Referensi dana masuk sudah digunakan.']);$p->update($data+['status'=>'paid','bank_reference'=>$ref,'paid_at'=>now()]);$o->update(['status'=>'processing','payment_status'=>'paid']);$o->payment()->update(['status'=>'settlement','gateway_transaction_id'=>$ref]);foreach($o->sellerOrders()->lockForUpdate()->get() as $so){$so->update(['status'=>'processing','processed_at'=>now()]);$so->shipment?->update(['status'=>'processing']);$so->statusHistories()->create(['changed_by'=>auth()->id(),'old_status'=>'pending_payment','new_status'=>'processing','actor_type'=>'admin','description'=>'Dana QRIS dicocokkan dengan rekening.']);}app(CommissionService::class)->recordPaidOrder($o);}elseif($d['decision']==='reject'){abort_unless($p->status==='review',409);$p->update($data+['status'=>'rejected']);}else{ // cancellation only after administrator verifies no money received; never auto-release a paid order
 $p->update($data+['status'=>'cancelled']);foreach($o->items()->orderBy('product_id')->get() as $i){Product::whereKey($i->product_id)->increment('stock',$i->quantity);InventoryMovement::create(['product_id'=>$i->product_id,'type'=>'in','quantity'=>$i->quantity,'reference'=>$o->order_number,'notes'=>'Pembatalan reservasi QRIS']);}$o->update(['status'=>'cancelled','payment_status'=>'cancelled']);$o->payment()->update(['status'=>'cancelled']);foreach($o->sellerOrders()->lockForUpdate()->get() as $so){$so->update(['status'=>'cancelled']);$so->shipment?->update(['status'=>'cancelled']);$so->statusHistories()->create(['changed_by'=>auth()->id(),'old_status'=>'pending_payment','new_status'=>'cancelled','actor_type'=>'admin','description'=>$d['note']]);}}
 AdminActivityLog::record('qris_'.$d['decision'],auth()->id(),null,$d['note'],['order_id'=>$o->id]);},3);return back()->with('success','Keputusan pembayaran tersimpan.');}
}
