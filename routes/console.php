<?php
use Illuminate\Support\Facades\{Artisan,Schedule};
use App\Models\SellerOrder;
use App\Services\{SellerMonitoring,SellerOrderCompletion};
Artisan::command('growmate:monitor-sellers',function(){app(SellerMonitoring::class)->monitor();$this->info('Monitoring seller selesai.');});
Artisan::command('growmate:complete-orders',function(){SellerOrder::where('status','shipped')->whereHas('shipment',fn($q)=>$q->where('auto_complete_at','<=',now()))->chunkById(100,function($orders){foreach($orders as $order)app(SellerOrderCompletion::class)->complete($order->id);});$this->info('Pemeriksaan pesanan selesai.');});
Schedule::command('growmate:monitor-sellers')->dailyAt('00:00')->timezone('Asia/Jakarta')->withoutOverlapping();
Schedule::command('growmate:complete-orders')->hourly()->withoutOverlapping();

Artisan::command('growmate:mature-commissions',function(){app(\App\Services\SellerPayoutService::class)->mature();$this->info('Komisi matang diperiksa.');});
Artisan::command('growmate:prepare-payouts',function(){$n=app(\App\Services\SellerPayoutService::class)->generate();$this->info("$n rekap pencairan disiapkan; tidak ada transfer otomatis.");});
Schedule::command('growmate:mature-commissions')->hourly()->withoutOverlapping();
Schedule::command('growmate:prepare-payouts')->weeklyOn(1,'00:15')->timezone('Asia/Jakarta')->withoutOverlapping();
