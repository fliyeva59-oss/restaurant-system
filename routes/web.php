<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ReservationController;
use App\Http\Controllers\TableController;
use App\Http\Controllers\KitchenController; 
use App\Http\Controllers\AuthController;
use App\Http\Controllers\MenuController;

/*
|--------------------------------------------------------------------------
| 1. ÜMUMİ VƏ MÜŞTƏRİ MARŞRUTLARI (Giriş tələb olunmur)
|--------------------------------------------------------------------------
*/

// Ana səhifə və Menyu
Route::get('/', function () { return view('welcome'); })->name('welcome');
Route::get('/categories', [CategoryController::class, 'index'])->name('categories.index');
Route::get('/products', [ProductController::class, 'index'])->name('products.index');

//  MÜŞTƏRİ QR MENYU VƏ SİFARİŞ MARŞRUTLARI (Giriş tələb olunmur)
Route::get('/table/{id}', [MenuController::class, 'showMenu'])->name('client.menu');
Route::post('/table/{id}/order', [MenuController::class, 'submitOrder'])->name('client.submitOrder');

// AVTOMATİK MENYU DAŞIMA SƏHİFƏSİ
Route::get('/setup-menu', [ProductController::class, 'setupMenu'])->name('products.setupMenu');

//  SƏBƏT (CART) MARŞRUTLARI
Route::prefix('cart')->name('cart.')->group(function () {
    Route::get('/', [CartController::class, 'index'])->name('index');
    Route::post('/add/{id}', [CartController::class, 'add'])->name('add'); 
    Route::patch('/update', [CartController::class, 'update'])->name('update');
    Route::delete('/remove', [CartController::class, 'remove'])->name('remove');
    Route::post('/checkout', [CartController::class, 'checkout'])->name('checkout');
});

//  SİFARİŞİN TAMAMLANMASI (CHECKOUT) VƏ ÖDƏNİŞ SİSTEMİ
Route::prefix('checkout')->name('checkout.')->group(function () {
    Route::get('/', [CheckoutController::class, 'index'])->name('index');
    Route::post('/store', [CheckoutController::class, 'store'])->name('store');
    Route::get('/payment/{order}', [CheckoutController::class, 'payment'])->name('payment');
    Route::post('/payment/{order}/process', [CheckoutController::class, 'process_payment'])->name('process_payment');
    Route::get('/success/{order}', [CheckoutController::class, 'success'])->name('success');
});

/*
|--------------------------------------------------------------------------
| REAL AUTENTİFİKASİYA MARŞRUTLARI (Giriş / Çıxış)
|--------------------------------------------------------------------------
*/
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

/*
|--------------------------------------------------------------------------
| 2. MÜŞTƏRİ PANELİ (Giriş mütləqdir - Auth & Verified)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'verified'])->group(function () {
    
    Route::get('/dashboard', function () { return view('dashboard'); })->name('dashboard');

    // Profil tənzimləmələri
    Route::prefix('profile')->name('profile.')->group(function () {
        Route::get('/', [ProfileController::class, 'edit'])->name('edit');
        Route::patch('/', [ProfileController::class, 'update'])->name('update');
        Route::delete('/', [ProfileController::class, 'destroy'])->name('destroy');
    });

    //  REZERVASİYA SİSTEMİ (Müştərinin öz rezervasiyaları və yeni rezerv yaratması)
    Route::prefix('reservation')->name('reservation.')->group(function () {
        Route::get('/', [ReservationController::class, 'index'])->name('index');
        Route::post('/', [ReservationController::class, 'store'])->name('store');
    });

    //  ANLIQ MASA SEÇİMİ
    Route::get('/tables', [TableController::class, 'index'])->name('tables.index');
    Route::post('/tables/{id}/reserve', [TableController::class, 'reserve'])->name('tables.reserve');
});

/*
|--------------------------------------------------------------------------
| 3. MƏTBƏX PANELİ (Kitchen)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->prefix('kitchen')->name('kitchen.')->group(function () {
    // Aşpazın ana paneli
    Route::get('/dashboard', [KitchenController::class, 'index'])->name('dashboard');
    
    // Sifarişin statusunu yeniləmək (pending -> preparing -> ready)
    Route::post('/order/{id}/update-status/{status}', [KitchenController::class, 'updateStatus'])->name('order.updateStatus');
    
    // AJAX / Canlı yenilənmə dataları üçün marşrutlar
    Route::get('/data', [KitchenController::class, 'kitchenData'])->name('data');
    Route::get('/count', [KitchenController::class, 'count'])->name('count');
});

/*
|--------------------------------------------------------------------------
| 4. ADMIN PANELİ (Admin & Statistika)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    
    // Admin Ana Səhifə (Dashboard)
    Route::get('/', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard_alt');

    // Sifarişlərin müstəqil idarəetmə siyahısı və filtri
    Route::get('/orders', [AdminController::class, 'ordersIndex'])->name('orders.index');
    
    // Admin panelindəki status düymələrinin marşrutu
    Route::patch('orders/{id}/status', [AdminController::class, 'updateOrderStatus'])->name('orders.updateStatus');
    
    //  MƏTBƏXDƏN GƏLƏN ANLIQ BİLDİRİŞLƏRİ TUTMAQ ÜÇÜN MARŞRUT
    Route::get('/check-completed', [AdminController::class, 'checkCompletedOrders'])->name('checkCompleted');

    //  ANLIQ YENİ SİFARİŞ VƏ REZERVASİYALARI ARXA FONDA YOXLAMAQ ÜÇÜN MULTI-API MARŞRUTU
    Route::get('/check-new-notifications', [AdminController::class, 'checkNewNotifications'])->name('checkNotifications');

    // Admin üçün Rezervasiyaların siyahısı və təsdiq/imtina marşrutları
    Route::get('/reservations', [ReservationController::class, 'adminIndex'])->name('reservations.index');
    
    // Həm GET həm POST dəstəkləyən marşrut 
    Route::match(['get', 'post'], '/reservations/{id}/status/{status}', [ReservationController::class, 'updateStatus'])->name('reservations.status');
    
    // Masaları idarə etmək və ya boşaltmaq funksiyası
    Route::post('/tables/{id}/free', [TableController::class, 'freeTable'])->name('tables.free');

    // KATEGORİYALAR CRUD 
    Route::get('/categories', [CategoryController::class, 'adminIndex'])->name('categories.index');
    Route::post('/categories', [CategoryController::class, 'store'])->name('categories.store');
    Route::get('/categories/{id}/edit', [CategoryController::class, 'edit'])->name('categories.edit');
    Route::put('/categories/{id}', [CategoryController::class, 'update'])->name('categories.update');
    Route::delete('/categories/{id}', [CategoryController::class, 'destroy'])->name('categories.destroy');
    
    //  MƏHSULLAR CRUD 
    Route::get('/products', [ProductController::class, 'adminIndex'])->name('products.index');
    Route::post('/products', [ProductController::class, 'store'])->name('products.store');
    Route::get('/products/{id}/edit', [ProductController::class, 'edit'])->name('products.edit');
    Route::put('/products/{id}', [ProductController::class, 'update'])->name('products.update');
    Route::delete('/products/{id}', [ProductController::class, 'destroy'])->name('products.destroy');
});