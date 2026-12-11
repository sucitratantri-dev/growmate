<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use App\Models\Store;
use App\Models\User;
use App\Models\PlatformSetting;
use Illuminate\Http\Request;
use App\Models\PlatformCommission;

class AdminReportController extends Controller
{
    public function index()
    {
        abort_unless(auth()->user()?->role === 'admin', 403);

        // LAPORAN TRANSAKSI

        $paidOrders = Order::where(
            'payment_status',
            'paid'
        );

        $stats = [

            'sales' => PlatformCommission::whereIn('status',['pending','held','earned'])->sum('product_subtotal'),

            'transactions' => (clone $paidOrders)->count(),

            'total_orders' => Order::count(),

            'customers' => User::where(
                'role',
                'customer'
            )->count(),

            'sellers' => User::where(
                'role',
                'seller'
            )->count(),

            'products' => Product::count(),

            'active_stores' => Store::where(
                'status',
                'approved'
            )->where(
                'operational_status',
                'active'
            )->whereHas('user', function ($query) {
                $query->where('account_status', 'active');
            })->count(),

            'inactive_stores' => Store::where(
                'status',
                'approved'
            )->where(
                'operational_status',
                'inactive'
            )->count(),

        ];

        // PENGAWASAN SELLER

        $stores = Store::with('user')
            ->withCount('products')
            ->where('status', 'approved')
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $settings = PlatformSetting::current();

        $stats['commission_earned'] =
            PlatformCommission::where(
                'status',
                'earned'
            )->sum('commission_amount');

        $stats['commission_pending'] =
            PlatformCommission::where(
                'status',
                'pending'
            )->sum('commission_amount');

        return view('admin.reports', compact(
            'stats',
            'stores',
            'settings'
        ));    
    }



public function transactions(Request $request)
{
    abort_unless(
        auth()->user()?->role === 'admin',
        403
    );

    $data = $request->validate([
        'search' => 'nullable|string|max:150',
        'status' => 'nullable|in:all,pending,earned,held,reversed',
        'from' => 'nullable|date_format:Y-m-d',
        'to' => 'nullable|date_format:Y-m-d',
    ]);

    $search = trim($data['search'] ?? '');
    $status = $data['status'] ?? 'all';
    $from = $data['from'] ?? null;
    $to = $data['to'] ?? null;

    if ($from && $to && $to < $from) {

        throw \Illuminate\Validation\ValidationException::withMessages([
            'to' => 'Tanggal akhir harus setelah atau sama dengan tanggal mulai.',
        ]);
    }

    $settings = PlatformSetting::current();

    // STATISTIK KOMISI

    $stats = [

        'earned' => PlatformCommission::where(
            'status',
            'earned'
        )->sum('commission_amount'),

        'pending' => PlatformCommission::where(
            'status',
            'pending'
        )->sum('commission_amount'),

        'held' => PlatformCommission::where(
            'status',
            'held'
        )->sum('commission_amount'),

        'reversed' => PlatformCommission::where(
            'status',
            'reversed'
        )->sum('commission_amount'),

    ];

    // QRIS manual reversals are item-level adjustments; the old order-item snapshot remains intact.
    foreach (\App\Models\QrisReturn::where('status','refunded')->cursor() as $case) {
        $stats['reversed'] += collect($case->refund_items ?? [])->sum('commission_reversed');
    }

    // DATA KOMISI PLATFORM

    $query = PlatformCommission::query();

    if ($search !== '') {

        $query->where(function ($q) use ($search) {

            $q->where(
                'product_name',
                'like',
                '%' . $search . '%'
            )->orWhere(
                'store_name',
                'like',
                '%' . $search . '%'
            )->orWhere(
                'reference_number',
                'like',
                '%' . $search . '%'
            );
        });
    }

    if ($status !== 'all') {
        $query->where('status', $status);
    }

    if ($from) {
        $query->whereDate('created_at', '>=', $from);
    }

    if ($to) {
        $query->whereDate('created_at', '<=', $to);
    }

    $daily = (clone $query)->where('status','earned')->whereNotNull('recognized_at')->where('recognized_at','>=',now()->subDays(29)->startOfDay())->selectRaw('DATE(recognized_at) as day, SUM(commission_amount) as amount')->groupByRaw('DATE(recognized_at)')->orderBy('day')->get();
    $commissions = $query
        ->latest()
        ->paginate(15)
        ->withQueryString();

    return view('admin.reports.transactions', compact(
        'commissions',
        'daily',
        'settings',
        'stats',
        'search',
        'status',
        'from',
        'to'
    ));
}

    public function export(Request $request)
    {
        abort_unless(auth()->user()?->role === 'admin',403);
        $d=$request->validate(['search'=>'nullable|string|max:150','status'=>'nullable|in:all,pending,earned,held,reversed','from'=>'nullable|date_format:Y-m-d','to'=>'nullable|date_format:Y-m-d']);
        abort_if(!empty($d['from']) && !empty($d['to']) && $d['from']>$d['to'],422);
        $q=PlatformCommission::query();
        if(!empty($d['search'])){$term='%'.$d['search'].'%';$q->where(fn($x)=>$x->where('product_name','like',$term)->orWhere('store_name','like',$term)->orWhere('reference_number','like',$term));}
        if(!empty($d['status']) && $d['status']!=='all')$q->where('status',$d['status']);
        if(!empty($d['from']))$q->whereDate('created_at','>=',$d['from']);
        if(!empty($d['to']))$q->whereDate('created_at','<=',$d['to']);
        return response()->streamDownload(function()use($q){$f=fopen('php://output','w');fwrite($f,"\xEF\xBB\xBF");fputcsv($f,['Referensi','Toko','Produk','Qty','Subtotal','Tarif (%)','Komisi','Status','Tanggal tercatat','Tanggal diakui'],',','"','');$safe=fn($v)=>preg_match('/^[\s]*[=+@-]|^[\t\r\n]/u',(string)$v)?"'".$v:$v;foreach($q->orderBy('id')->cursor() as $c){fputcsv($f,[$safe($c->reference_number),$safe($c->store_name),$safe($c->product_name),$c->quantity,$c->product_subtotal,$c->commission_rate,$c->commission_amount,$c->status,$c->created_at->toDateTimeString(),$c->recognized_at?->toDateTimeString()],',','"','');}fclose($f);},'growmate-komisi-'.now()->format('Ymd').'.csv',['Content-Type'=>'text/csv; charset=UTF-8','Cache-Control'=>'no-store']);
    }
}
