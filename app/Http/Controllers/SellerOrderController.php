<?php
namespace App\Http\Controllers;
use App\Models\{Order,SellerOrder,Store};
use App\Services\SellerOrderCompletion;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{DB,Storage};

class SellerOrderController extends Controller
{
    private function store(): Store {
        $u=auth()->user(); abort_unless($u && $u->role==='seller' && $u->account_status==='active' && $u->store?->status==='approved',403); return $u->store;
    }
    private function owned(SellerOrder $o): void { abort_unless((int)$o->store_id===(int)$this->store()->id && $o->order?->payment_status==='paid',404); }
    public function index(Request $request) {
        $store=$this->store(); $status=$request->validate(['status'=>'nullable|in:processing,shipped,completed'])['status']??null;
        $orders=SellerOrder::where('store_id',$store->id)->whereHas('order',fn($q)=>$q->where('payment_status','paid'))->with(['items','shipment','order'])->when($status,fn($q)=>$q->where('status',$status))->latest()->paginate(15)->withQueryString();
        return view('seller.orders.index',compact('orders','status'));
    }
    public function show(SellerOrder $sellerOrder) { $this->owned($sellerOrder); $sellerOrder->load(['order','items','shipment','statusHistories','disputes']); return view('seller.orders.show',compact('sellerOrder')); }
    public function ship(Request $request,SellerOrder $sellerOrder) {
        $this->owned($sellerOrder);
        $data=$request->validate(['courier'=>'required|string|max:100','tracking_number'=>'required|string|max:100','estimated_arrival_at'=>'required|date_format:Y-m-d|after_or_equal:today','shipping_proof'=>'required|image|mimes:jpg,jpeg,png,webp|max:4096']);
        $path=$request->file('shipping_proof')->store('shipping-proofs','local');
        abort_unless($path,500,'Gagal menyimpan bukti pengiriman.');
        try {
            DB::transaction(function() use($sellerOrder,$data,$path){
                $parent=Order::whereKey($sellerOrder->order_id)->lockForUpdate()->firstOrFail();
                $o=SellerOrder::whereKey($sellerOrder->id)->lockForUpdate()->firstOrFail();
                $this->owned($o); abort_unless($parent->payment_status==='paid' && $o->status==='processing' && !$o->hasActiveDispute(),409);
                $arrival=\Illuminate\Support\Carbon::parse($data['estimated_arrival_at'])->endOfDay();
                $o->shipment()->updateOrCreate([],['order_id'=>$parent->id,'courier'=>$data['courier'],'tracking_number'=>$data['tracking_number'],'shipping_proof'=>$path,'status'=>'shipped','shipped_at'=>now(),'estimated_arrival_at'=>$arrival,'auto_complete_at'=>$arrival->copy()->addDays(3)]);
                $o->update(['status'=>'shipped','processed_at'=>now()]);
                $o->statusHistories()->create(['changed_by'=>auth()->id(),'old_status'=>'processing','new_status'=>'shipped','actor_type'=>'seller','description'=>'Seller mengirim pesanan.']);
                $o->store()->update(['last_activity_at'=>now()]);
                if(!$parent->sellerOrders()->whereNotIn('status',['shipped','completed'])->exists()) $parent->update(['status'=>'shipped']);
            });
        } catch(\Throwable $e) { Storage::disk('local')->delete($path); throw $e; }
        return back()->with('success','Pengiriman berhasil dicatat.');
    }
    public function receive(SellerOrder $sellerOrder, SellerOrderCompletion $completion) {
        abort_unless((int)$sellerOrder->order?->user_id===(int)auth()->id(),404);
        abort_unless($completion->complete($sellerOrder->id,auth()->id()),409,'Pesanan belum dapat diselesaikan.');
        return back()->with('success','Penerimaan dikonfirmasi.');
    }
    public function dispute(Request $request, SellerOrder $sellerOrder) {
        abort_unless((int)$sellerOrder->order?->user_id===(int)auth()->id(),404);
        abort_if($sellerOrder->payoutItem()->exists(),409,'Dana telah masuk pencairan; hubungi Admin.');
        $data=$request->validate(['reason'=>'required|string|min:10|max:2000']);
        DB::transaction(function() use($sellerOrder,$data){
            $parent=Order::whereKey($sellerOrder->order_id)->lockForUpdate()->firstOrFail();
            $o=SellerOrder::whereKey($sellerOrder->id)->lockForUpdate()->firstOrFail();
            abort_unless((int)$parent->user_id===(int)auth()->id() && $parent->payment_status==='paid' && ($o->status==='shipped' || ($o->status==='completed' && $o->completed_at && $o->completed_at->gte(now()->subDays(7)))) && !$o->hasActiveDispute() && !$o->payoutItem()->exists(),409);
            $o->disputes()->create(['user_id'=>auth()->id(),'type'=>'package_not_received','reason'=>$data['reason'],'previous_status'=>$o->status,'status'=>'open']);
            app(\App\Services\CommissionService::class)->hold($o);
            $o->statusHistories()->create(['changed_by'=>auth()->id(),'old_status'=>$o->status,'new_status'=>$o->status,'actor_type'=>'customer','description'=>'Customer melaporkan kendala pengiriman. Komisi ditahan.']);
        });
        return back()->with('success','Kendala dilaporkan. Tunggu tanggapan Seller.');
    }
    public function respond(Request $request,SellerOrder $sellerOrder) {
        $this->owned($sellerOrder); $data=$request->validate(['response'=>'required|string|min:10|max:2000']);
        DB::transaction(function() use($sellerOrder,$data){
            $o=SellerOrder::whereKey($sellerOrder->id)->lockForUpdate()->firstOrFail(); $this->owned($o);
            $d=$o->disputes()->whereIn('status',['open','reviewing','escalated'])->latest()->firstOrFail();
            $d->update(['seller_response'=>$data['response'],'status'=>'reviewing']);
            $o->store()->update(['last_activity_at'=>now()]);
        });
        return back()->with('success','Tanggapan kendala tersimpan.');
    }
    public function proof(SellerOrder $sellerOrder) {
        $user=auth()->user(); $owner=(int)$sellerOrder->order?->user_id===(int)$user->id;
        $seller=$user->role==='seller' && (int)$user->store?->id===(int)$sellerOrder->store_id;
        abort_unless($owner || $seller,404);
        $path=$sellerOrder->shipment?->shipping_proof; $disk=Storage::disk('local');
        abort_unless($path && $disk->exists($path),404);
        return $disk->response($path,null,['Cache-Control'=>'private, no-store','X-Content-Type-Options'=>'nosniff'],'inline');
    }
}
