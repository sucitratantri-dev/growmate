<?php
namespace App\Services;
use App\Models\{SellerOrder,Store,SellerPayout,AdminActivityLog};
use Illuminate\Support\Facades\DB;
class SellerPayoutService {
 public function amount(SellerOrder $o):float {return round((float)$o->commissions()->where('status','earned')->sum('seller_net_amount')+(float)$o->shipping_cost-(float)$o->returns()->where('status','refunded')->sum('shipping_refund'),2);}
 public function eligible(SellerOrder $o,$cutoff):bool {
  return $o->status==='completed' && $o->completed_at && $o->completed_at->lte($cutoff->copy()->subDays(7)) && $o->order?->payment_status==='paid' && $o->order?->manualQris?->status==='paid' && !$o->hasActiveDispute() && !$o->payoutItem()->exists() && $o->commissions()->exists() && !$o->commissions()->whereNotIn('status',['earned','reversed'])->exists();
 }
 public function mature():void {SellerOrder::where('status','completed')->where('completed_at','<=',now()->subDays(7))->chunkById(100,function($orders){foreach($orders as $o)app(CommissionService::class)->recognize($o);});}
 public function generate():int {
  $week=now('Asia/Jakarta')->startOfWeek()->startOfDay();$cutoff=$week->copy()->setTimezone(config('app.timezone'));$count=0;$this->mature();
  Store::where('status','approved')->whereNotNull('bank_account_number')->chunkById(50,function($stores)use($week,$cutoff,&$count){foreach($stores as $store){$created=DB::transaction(function()use($store,$week,$cutoff){$s=Store::whereKey($store->id)->lockForUpdate()->firstOrFail();if(!$s->bank_name||!$s->bank_account_name||!$s->bank_account_number||SellerPayout::where('store_id',$s->id)->whereDate('week_start',$week->toDateString())->exists())return false;$list=[];$total=0;foreach(SellerOrder::where('store_id',$s->id)->where('status','completed')->where('completed_at','<=',$cutoff->copy()->subDays(7))->orderBy('id')->lockForUpdate()->get() as $o){if(!$this->eligible($o,$cutoff))continue;$a=$this->amount($o);if($a<=0)continue;$list[]=[$o->id,$a];$total+=$a;}if($total<10000)return false;$p=SellerPayout::create(['store_id'=>$s->id,'week_start'=>$week->toDateString(),'amount'=>$total,'destination'=>['bank'=>$s->bank_name,'account'=>$s->bank_account_number,'holder'=>$s->bank_account_name],'status'=>'pending']);foreach($list as [$id,$a])$p->items()->create(['seller_order_id'=>$id,'amount'=>$a]);AdminActivityLog::record('payout_batch',null,$s->id,'Rekap pencairan mingguan.', ['payout_id'=>$p->id,'amount'=>$total]);return true;},3);if($created)$count++;}});return $count;
 }
}
