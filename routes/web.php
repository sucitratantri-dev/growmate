
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\{
    StoreController,
    AuthController,
    CartController,
    CheckoutController,
    AdminController,
    PaymentWebhookController,
    SellerController
};
use App\Http\Controllers\SellerProductController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AdminUserController;
use App\Http\Controllers\AdminReportController;
use App\Http\Controllers\AdminSettingController;

// ==============================
// HALAMAN UTAMA
// ==============================

Route::get('/', [StoreController::class, 'home'])
    ->name('home');

Route::get('/shop', [StoreController::class, 'shop'])
    ->name('shop');

Route::get('/starter-kits', [StoreController::class, 'starterKits'])
    ->name('starter-kits');

Route::get('/starter-kits/{starterKit:slug}', [StoreController::class, 'starterKitDetail'])
    ->name('starter-kits.show');

Route::get('/products/{product:slug}', [StoreController::class, 'product'])
    ->name('products.show');

Route::get('/articles', [StoreController::class, 'articles'])
    ->name('articles');

Route::get('/articles/{article:slug}', [StoreController::class, 'article'])
    ->name('articles.show');

Route::get('/whatsapp', [StoreController::class, 'whatsapp'])
    ->name('whatsapp');

Route::get('/features/{slug}', [StoreController::class, 'page'])
    ->name('features.show');


// ==============================
// AUTENTIKASI
// ==============================

Route::get('/login', [AuthController::class, 'showLogin'])
    ->name('login');

Route::post('/login', [AuthController::class, 'login'])
    ->name('login.post');

Route::get('/register', [AuthController::class, 'showRegister'])
    ->name('register');

Route::post('/register', [AuthController::class, 'register'])
    ->name('register.post');

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');


// ==============================
// KERANJANG
// ==============================

Route::get('/cart', [CartController::class, 'index'])
    ->name('cart');

Route::post('/cart/add/{product}', [CartController::class, 'add'])
    ->name('cart.add');

Route::patch('/cart', [CartController::class, 'update'])
    ->name('cart.update');

Route::delete('/cart/{id}', [CartController::class, 'remove'])
    ->name('cart.remove');


// ==============================
// CHECKOUT DAN PESANAN
// ==============================

Route::middleware('auth')->group(function () {
    Route::get('/checkout', [CheckoutController::class, 'show'])
        ->name('checkout');

    Route::post('/checkout', [CheckoutController::class, 'store'])
        ->name('checkout.store');

    Route::get('/orders', [CheckoutController::class, 'orders'])
        ->name('orders');

    Route::get('/orders/{order}', [CheckoutController::class, 'order'])
        ->name('orders.show');

    Route::get('/orders/{order}/payment', [CheckoutController::class, 'payment'])
        ->name('payment.show');

    // CHAT: participants only; mutation routes use CSRF-protected POST/PATCH.
    Route::get('/chat', [ChatController::class, 'index'])->name('chat.index');
    Route::get('/chat/inbox', [ChatController::class, 'inbox'])->middleware('throttle:120,1,gm-chat-inbox')->name('chat.inbox');
    Route::get('/chat/counts', [ChatController::class, 'counts'])->middleware('throttle:120,1,gm-chat-counts')->name('chat.counts');
    Route::post('/chat/start/{product}', [ChatController::class, 'start'])->middleware('throttle:30,1,gm-chat-start')->name('chat.start');
    Route::post('/chat/kit/{kit}', [ChatController::class, 'startKit'])->middleware('throttle:30,1,gm-chat-start')->name('chat.kit');
    Route::post('/chat/store/{store}', [ChatController::class, 'startStore'])->middleware('throttle:30,1,gm-chat-start')->name('chat.store');
    Route::post('/chat/order/{sellerOrder}', [ChatController::class, 'startOrder'])->middleware('throttle:30,1,gm-chat-start')->name('chat.order');
    Route::get('/chat/photo/{message}', [ChatController::class, 'photo'])->name('chat.photo');
    Route::get('/chat/{conversation}', [ChatController::class, 'show'])->name('chat.show');
    Route::get('/chat/{conversation}/feed', [ChatController::class, 'feed'])->middleware('throttle:120,1,gm-chat-feed')->name('chat.feed');
    Route::post('/chat/{conversation}', [ChatController::class, 'send'])->middleware('throttle:30,1,gm-chat-send')->name('chat.send');
    Route::patch('/chat/{conversation}/archive', [ChatController::class, 'archive'])->name('chat.archive');
    Route::post('/chat/{conversation}/report', [ChatController::class, 'report'])->middleware('throttle:5,1,gm-chat-report')->name('chat.report');

    Route::post('/checkout/buy-now/{product}', [CheckoutController::class, 'buyNow'])
        ->name('checkout.buy-now'); 

});


// ==============================
// PAYMENT WEBHOOK
// ==============================

Route::post('/webhooks/midtrans', [PaymentWebhookController::class, 'midtrans'])
    ->name('webhooks.midtrans');


// Seller registration remains accessible to guests.
Route::get('/seller/register', [SellerController::class, 'create'])->name('seller.register');
Route::post('/seller/register', [SellerController::class, 'store'])->middleware('throttle:5,1')->name('seller.register.store');
Route::prefix('seller')->name('seller.')->middleware('auth')->group(function () {
    Route::get('/application-status', [SellerController::class, 'applicationStatus'])->name('application.status');
    Route::get('/dashboard', [SellerController::class, 'dashboard'])->name('dashboard');
    Route::get('/chat', [ChatController::class, 'index'])->name('chat.index');
    Route::get('/chat/inbox', [ChatController::class, 'inbox'])->middleware('throttle:120,1,gm-chat-inbox')->name('chat.inbox');
    Route::get('/chat/settings', [ChatController::class, 'settings'])->name('chat.settings');
    Route::patch('/chat/settings', [ChatController::class, 'saveSettings'])->name('chat.settings.update');
    Route::get('/chat/{conversation}', [ChatController::class, 'show'])->name('chat.show');
    Route::get('/products', [SellerProductController::class, 'index'])->name('products');
    Route::get('/products/create', [SellerProductController::class, 'create'])->name('products.create');
    Route::post('/products', [SellerProductController::class, 'store'])->name('products.store');
    Route::get('/products/{product}/edit', [SellerProductController::class, 'edit'])->name('products.edit');
    Route::put('/products/{product}', [SellerProductController::class, 'update'])->name('products.update');
    Route::delete('/products/{product}', [SellerProductController::class, 'destroy'])->name('products.destroy');
    Route::get('/starter-kits', [\App\Http\Controllers\SellerWorkspaceController::class, 'kits'])->name('starter-kits.index');
    Route::get('/starter-kits/create', [\App\Http\Controllers\SellerWorkspaceController::class, 'kitForm'])->name('starter-kits.create');
    Route::post('/starter-kits', [\App\Http\Controllers\SellerWorkspaceController::class, 'saveKit'])->name('starter-kits.store');
    Route::get('/starter-kits/{kit}/edit', [\App\Http\Controllers\SellerWorkspaceController::class, 'kitForm'])->name('starter-kits.edit');
    Route::put('/starter-kits/{kit}', [\App\Http\Controllers\SellerWorkspaceController::class, 'saveKit'])->name('starter-kits.update');
    Route::delete('/starter-kits/{kit}', [\App\Http\Controllers\SellerWorkspaceController::class, 'deleteKit'])->name('starter-kits.destroy');
    Route::get('/journal', [\App\Http\Controllers\SellerWorkspaceController::class, 'articles'])->name('articles.index');
    Route::get('/journal/create', [\App\Http\Controllers\SellerWorkspaceController::class, 'articleForm'])->name('articles.create');
    Route::post('/journal', [\App\Http\Controllers\SellerWorkspaceController::class, 'saveArticle'])->name('articles.store');
    Route::get('/journal/{article}/edit', [\App\Http\Controllers\SellerWorkspaceController::class, 'articleForm'])->name('articles.edit');
    Route::put('/journal/{article}', [\App\Http\Controllers\SellerWorkspaceController::class, 'saveArticle'])->name('articles.update');
    Route::delete('/journal/{article}', [\App\Http\Controllers\SellerWorkspaceController::class, 'deleteArticle'])->name('articles.destroy');
    Route::get('/store', [\App\Http\Controllers\SellerWorkspaceController::class, 'storeInfo'])->name('store');
    Route::patch('/store', [\App\Http\Controllers\SellerWorkspaceController::class, 'updateStore'])->name('store.update');
    Route::post('/store/reactivate', [\App\Http\Controllers\SellerWorkspaceController::class, 'requestReactivation'])->name('store.reactivate');
    Route::get('/statistics', [\App\Http\Controllers\SellerWorkspaceController::class, 'statistics'])->name('statistics');
    Route::get('/orders', [\App\Http\Controllers\SellerOrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{sellerOrder}', [\App\Http\Controllers\SellerOrderController::class, 'show'])->name('orders.show');
    Route::patch('/orders/{sellerOrder}/respond', [\App\Http\Controllers\SellerOrderController::class, 'respond'])->name('orders.respond');
    Route::patch('/orders/{sellerOrder}/ship', [\App\Http\Controllers\SellerOrderController::class, 'ship'])->name('orders.ship');
});
Route::get('/stores/{store:slug}', [\App\Http\Controllers\SellerWorkspaceController::class, 'publicStore'])->name('stores.show');
Route::post('/starter-kits/{kit}/cart', [\App\Http\Controllers\SellerWorkspaceController::class, 'addKit'])->name('starter-kits.cart');
Route::middleware('auth')->group(function () {
    Route::post('/seller-orders/{sellerOrder}/dispute', [\App\Http\Controllers\SellerOrderController::class, 'dispute'])->name('seller-orders.dispute');
    Route::patch('/seller-orders/{sellerOrder}/received', [\App\Http\Controllers\SellerOrderController::class, 'receive'])->name('seller-orders.receive');
    Route::get('/seller-orders/{sellerOrder}/proof', [\App\Http\Controllers\SellerOrderController::class, 'proof'])->name('seller-orders.proof');
});

// ==============================
// LOGIN KHUSUS ADMIN
// ==============================

Route::get('/admin/login', [AuthController::class, 'showAdminLogin'])
    ->name('admin.login');

Route::post('/admin/login', [AuthController::class, 'adminLogin'])
    ->middleware('throttle:5,1')
    ->name('admin.login.post');

// ==============================
// ADMIN
// ==============================

Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'admin'])
    ->group(function () {

        Route::get('/reports/stores/{store}', [\App\Http\Controllers\AdminOperationsController::class,'store'])->name('reports.stores.show');
        Route::patch('/reports/stores/{store}', [\App\Http\Controllers\AdminOperationsController::class,'change'])->name('reports.stores.change');
        Route::get('/reports/chat', [\App\Http\Controllers\AdminChatReportController::class,'index'])->name('reports.chat');
        Route::get('/reports/chat/{report}/photo', [\App\Http\Controllers\AdminChatReportController::class,'photo'])->name('reports.chat.photo');
        Route::patch('/reports/chat/{report}', [\App\Http\Controllers\AdminChatReportController::class,'resolve'])->name('reports.chat.resolve');
        Route::get('/reports/logs', [\App\Http\Controllers\AdminOperationsController::class,'logs'])->name('reports.logs');
        Route::get('/reports/disputes', [\App\Http\Controllers\AdminOperationsController::class,'disputes'])->name('reports.disputes');
        Route::patch('/reports/disputes/{dispute}', [\App\Http\Controllers\AdminOperationsController::class,'resolve'])->name('reports.disputes.resolve');
        Route::get('/reports/export', [AdminReportController::class,'export'])->name('reports.export');
        // Dashboard
        Route::get('/', [AdminController::class, 'dashboard'])
            ->name('dashboard');


        // Artikel
        Route::get('/articles', [AdminController::class, 'articles'])
            ->name('articles');

        Route::patch('/articles/{article}/moderate', [\App\Http\Controllers\SellerWorkspaceController::class, 'moderate'])->name('articles.moderate');
        Route::post('/articles', [AdminController::class, 'articleStore'])
            ->name('articles.store');
        
        // Pengajuan Seller
        Route::get('/seller-applications', [AdminController::class, 'sellerApplications'])
            ->name('seller-applications');

        Route::get('/seller-applications/{store}', [AdminController::class, 'sellerApplicationDetail'])
            ->name('seller-applications.show');

        Route::patch('/seller-applications/{store}/approve', [AdminController::class, 'sellerApplicationApprove'])
            ->name('seller-applications.approve');

        Route::patch('/seller-applications/{store}/reject', [AdminController::class, 'sellerApplicationReject'])
            ->name('seller-applications.reject');

        Route::get('/seller-applications/{store}/ktp', [AdminController::class, 'sellerApplicationKtp'])
            ->name('seller-applications.ktp');

        // ==============================
        // KELOLA PENGGUNA
        // ==============================

        Route::get('/users', [
            AdminUserController::class,
            'index'
        ])->name('users');

        Route::get('/users/{user}', [
            AdminUserController::class,
            'show'
        ])->name('users.show');

        Route::patch('/users/{user}/suspend', [
            AdminUserController::class,
            'suspend'
        ])->name('users.suspend');

        Route::patch('/users/{user}/activate', [
            AdminUserController::class,
            'activate'
        ])->name('users.activate');

        // ==============================
        // LAPORAN PLATFORM
        // ==============================

        Route::get('/reports', [
            AdminReportController::class,
            'index'
        ])->name('reports');

        Route::get('/reports/settings', [
            AdminSettingController::class,
            'index'
        ])->name('reports.settings');

        Route::patch('/reports/settings', [
            AdminSettingController::class,
            'update'
        ])->name('reports.settings.update');

        Route::get('/reports/transactions', [
            AdminReportController::class,
            'transactions'
        ])->name('reports.transactions');    
    });


// ==============================
// CUSTOMER PROFILE
// ==============================

Route::middleware('auth')->group(function () {

    Route::get('/profile', [ProfileController::class, 'index'])
        ->name('profile');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::patch('/profile/password', [ProfileController::class, 'updatePassword'])
        ->name('profile.password');

});

// QRIS manual, retur, pencairan dan kategori. Semua endpoint transaksi memiliki autentikasi dan pengecekan pemilik.
Route::get('/media/public/{path}', [\App\Services\PublicMedia::class,'show'])->where('path','.*')->name('media.public');
Route::middleware('auth')->group(function(){
 Route::get('/orders/{order}/qris', [\App\Http\Controllers\ManualPaymentController::class,'qr'])->name('qris.image');
 Route::post('/orders/{order}/qris-proof', [\App\Http\Controllers\ManualPaymentController::class,'submit'])->middleware('throttle:10,1')->name('qris.submit');
 Route::get('/orders/{order}/qris-proof', [\App\Http\Controllers\ManualPaymentController::class,'proof'])->name('qris.proof');
 Route::post('/seller-orders/{sellerOrder}/returns', [\App\Http\Controllers\QrisReturnController::class,'create'])->middleware('throttle:10,1')->name('returns.create');
 Route::get('/returns/{case}/file/{kind}', [\App\Http\Controllers\QrisReturnController::class,'file'])->whereIn('kind',['evidence','refund','return'])->name('returns.file');
 Route::get('/payouts/{payout}/proof', [\App\Http\Controllers\SellerFinanceController::class,'proof'])->name('payouts.proof');
 Route::get('/seller/finance', [\App\Http\Controllers\SellerFinanceController::class,'seller'])->name('seller.finance');
 Route::post('/seller/finance/bank', [\App\Http\Controllers\SellerFinanceController::class,'bank'])->name('seller.finance.bank');
 Route::post('/returns/{case}/shipping', [\App\Http\Controllers\QrisReturnController::class,'returnShipping'])->name('returns.shipping');
 Route::post('/seller/returns/{case}/received', [\App\Http\Controllers\QrisReturnController::class,'returnReceived'])->name('seller.returns.received');
 Route::post('/seller/returns/{case}/respond', [\App\Http\Controllers\QrisReturnController::class,'respond'])->name('seller.returns.respond');
});
Route::prefix('admin')->name('admin.')->middleware(['auth','admin'])->group(function(){
 Route::get('/payments', [\App\Http\Controllers\ManualPaymentController::class,'index'])->name('qris');
 Route::get('/payments/{order}/proof', [\App\Http\Controllers\ManualPaymentController::class,'proof'])->name('qris.proof');
 Route::get('/returns/{case}/file/{kind}', [\App\Http\Controllers\QrisReturnController::class,'file'])->whereIn('kind',['evidence','refund','return'])->name('returns.file');
 Route::get('/payouts/{payout}/proof', [\App\Http\Controllers\SellerFinanceController::class,'proof'])->name('payouts.proof');
 Route::get('/payments/qris-image', [\App\Http\Controllers\ManualPaymentController::class,'adminQr'])->name('qris.image');
 Route::post('/payments/settings', [\App\Http\Controllers\ManualPaymentController::class,'settings'])->name('qris.settings');
 Route::post('/payments/{order}/review', [\App\Http\Controllers\ManualPaymentController::class,'review'])->name('qris.review');
 Route::get('/returns', [\App\Http\Controllers\QrisReturnController::class,'index'])->name('returns');
 Route::post('/returns/{case}/resolve', [\App\Http\Controllers\QrisReturnController::class,'resolve'])->name('returns.resolve');
 Route::get('/payouts', [\App\Http\Controllers\SellerFinanceController::class,'index'])->name('payouts');
 Route::post('/payouts/generate', [\App\Http\Controllers\SellerFinanceController::class,'generate'])->name('payouts.generate');
 Route::post('/payouts/{payout}/confirm', [\App\Http\Controllers\SellerFinanceController::class,'confirm'])->name('payouts.confirm');
 Route::get('/categories', [\App\Http\Controllers\AdminCategoryController::class,'index'])->name('categories');
 Route::post('/categories', [\App\Http\Controllers\AdminCategoryController::class,'store'])->name('categories.store');
 Route::patch('/categories/{category}', [\App\Http\Controllers\AdminCategoryController::class,'update'])->name('categories.update');
 Route::delete('/categories/{category}', [\App\Http\Controllers\AdminCategoryController::class,'delete'])->name('categories.destroy');
});
