<?php
namespace App\Services;
use App\Models\{Store,PlatformSetting,AdminActivityLog};
use Illuminate\Support\Facades\DB;
class SellerMonitoring {
 public function deactivate(Store $store,string $reason,?int $actor=null): void {
  $store->update(['operational_status'=>'inactive','deactivated_at'=>now(),'deactivation_reason'=>$reason,'deactivation_type'=>$actor?'manual':'automatic','reactivation_requested_at'=>null]);
  AdminActivityLog::record('store_deactivated',$actor,$store->id,$reason);
 }
 public function monitor(): void {
  $settings=PlatformSetting::current();
  Store::where('status','approved')->where('operational_status','active')->chunkById(100,function($stores) use($settings){foreach($stores as $candidate){DB::transaction(function() use($candidate,$settings){
   $s=Store::whereKey($candidate->id)->lockForUpdate()->firstOrFail();
   if(!$s->isOperational())return;
   $start=$s->operational_since??$s->ktp_verified_at??$s->reviewed_at??now();
   if(!$s->operational_since)$s->update(['operational_since'=>$start]);
   if(!$s->first_product_uploaded_at && ($first=$s->products()->min('created_at'))) $s->update(['first_product_uploaded_at'=>$first]);
   if(!$s->first_product_uploaded_at){
    if(now()->lt($start->copy()->addDays($settings->first_warning_days)))return;
    if(!$s->first_warning_at){$s->update(['first_warning_at'=>now()]);AdminActivityLog::record('seller_warning_first',null,$s->id,'Belum mengunggah produk.');return;}
    if(now()->gte($start->copy()->addDays($settings->final_warning_days)) && !$s->final_warning_at && now()->gte($s->first_warning_at->copy()->addDay())){$s->update(['final_warning_at'=>now()]);AdminActivityLog::record('seller_warning_final',null,$s->id,'Segera unggah produk sebelum toko dinonaktifkan.');return;}
    if($settings->auto_deactivate && $s->final_warning_at && now()->gte($s->final_warning_at->copy()->addDay()) && now()->gte($start->copy()->addDays($settings->no_product_limit_days)))$this->deactivate($s,'Melewati batas waktu tanpa unggah produk.');
    return;
   }
   $last=$s->last_activity_at??$start;
   if($s->inactivity_warning_at && $last->gt($s->inactivity_warning_at))$s->update(['inactivity_warning_at'=>null]);
   if(now()->lt($last->copy()->addDays($settings->inactivity_warning_days)))return;
   if(!$s->inactivity_warning_at){$s->update(['inactivity_warning_at'=>now()]);AdminActivityLog::record('seller_warning_inactivity',null,$s->id,'Tidak ada aktivitas pengelolaan toko.');return;}
   if($settings->auto_deactivate && now()->gte($last->copy()->addDays($settings->inactivity_limit_days)) && now()->gte($s->inactivity_warning_at->copy()->addDay()))$this->deactivate($s,'Melewati batas ketidakaktifan Seller.');
  });}});
 }
}
