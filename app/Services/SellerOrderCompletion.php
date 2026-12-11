<?php
namespace App\Services;
use App\Models\{Order,SellerOrder};
use Illuminate\Support\Facades\DB;
class SellerOrderCompletion {
    public function complete(int $id, ?int $buyerId=null): bool {
        return DB::transaction(function() use($id,$buyerId){
            $initial=SellerOrder::findOrFail($id);
            $parent=Order::whereKey($initial->order_id)->lockForUpdate()->firstOrFail();
            $o=SellerOrder::whereKey($id)->lockForUpdate()->firstOrFail();
            if($buyerId!==null && (int)$parent->user_id!==$buyerId) return false;
            if($o->status!=='shipped'||$parent->payment_status!=='paid'||$o->hasActiveDispute()||!$o->shipment) return false;
            if($buyerId===null && !$o->canAutoComplete()) return false;
            $o->update(['status'=>'completed','completed_at'=>now(),'received_at'=>$buyerId!==null?now():null,'completion_type'=>$buyerId!==null?'manual':'automatic']);
            $o->shipment->update(['status'=>'completed']);
            $o->statusHistories()->create(['changed_by'=>$buyerId,'old_status'=>'shipped','new_status'=>'completed','actor_type'=>$buyerId!==null?'customer':'system','description'=>$buyerId!==null?'Customer mengonfirmasi penerimaan.':'Batas konfirmasi terlewati; selesai administratif.']);
            app(CommissionService::class)->recognize($o);
            if($parent->allSellerOrdersCompleted()) $parent->update(['status'=>'completed']);
            return true;
        });
    }
}
