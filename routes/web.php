<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\UserDeliveryController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Customer\OrderController;
use App\Http\Controllers\Customer\ReviewController;
use App\Http\Controllers\SuperAdmin\GajiController;
use App\Http\Controllers\Admin\AdminOrderController;
use App\Http\Controllers\Admin\AdminPromoController;
use App\Http\Controllers\Admin\AdminReviewController;
use App\Http\Controllers\Customer\CheckoutController;
use App\Http\Controllers\Admin\AdminProductController;
use App\Http\Controllers\Admin\LaporanPromoController;
use App\Http\Controllers\Admin\AdminShippingController;
use App\Http\Controllers\Admin\LaporanUlasanController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\LaporanPesananController;
use App\Http\Controllers\Customer\InformationController;
use App\Http\Controllers\Admin\LaporanLabaRugiController;
use App\Http\Controllers\Customer\CustomerCartController;
use App\Http\Controllers\Delivery\DeliveryOrderController;
use App\Http\Controllers\SuperAdmin\PengeluaranController;
use App\Http\Controllers\Admin\LaporanPendapatanController;
use App\Http\Controllers\Admin\LaporanPengirimanController;
use App\Http\Controllers\Admin\LaporanStokBarangController;
use App\Http\Controllers\Delivery\DeliveryReportController;
use App\Http\Controllers\Delivery\DeliveryReviewController;
use App\Http\Controllers\Supplier\SupplierReportController;
use App\Http\Controllers\Customer\CustomerFavoritController;
use App\Http\Controllers\Customer\CustomerProductController;
use App\Http\Controllers\Customer\CustomerProfileController;
use App\Http\Controllers\Delivery\DeliveryProfileController;
use App\Http\Controllers\Supplier\SupplierProductController;
use App\Http\Controllers\Supplier\SupplierProfileController;
use App\Http\Controllers\Admin\LaporanMenuTerlarisController;
use App\Http\Controllers\SuperAdmin\SuperAdminUserController;
use App\Http\Controllers\Admin\LaporanProdukTerjualController;
use App\Http\Controllers\Customer\CustomerDashboardController;
use App\Http\Controllers\Delivery\DeliveryDashboardController;
use App\Http\Controllers\Supplier\SupplierDashboardController;
use App\Http\Controllers\Admin\LaporanSupplierProdukController;
use App\Http\Controllers\SuperAdmin\SuperAdminProfileController;
use App\Http\Controllers\SuperAdmin\SuperAdminDashboardController;
use App\Http\Controllers\SuperAdmin\SuperAdminSupplierProductController;

Route::get('/', function () {
    return view('welcome');
});

// === AUTH (no middleware) ===
Route::get('/auth/login',    [LoginController::class, 'create'])->name('auth.login');
Route::post('/auth/login',   [LoginController::class, 'store'])->name('auth.login.store');

Route::get('/auth/register', [RegisterController::class, 'create'])->name('auth.register');
Route::post('/auth/register',[RegisterController::class, 'store'])->name('auth.register.store');

Route::post('/auth/logout',  [LoginController::class, 'destroy'])->name('logout');


Route::middleware(['auth','role:super admin'])->prefix('superadmin')->as('superadmin.')
    ->group(function () {
        Route::get('/', [SuperAdminDashboardController::class, 'index'])->name('dashboard');

        Route::resource('users', SuperAdminUserController::class);

        Route::get('/profile', [SuperAdminProfileController::class, 'index'])->name('profile.index');
        Route::get('/profile/edit', [SuperAdminProfileController::class, 'edit'])->name('profile.edit');
        Route::put('/profile/update', [SuperAdminProfileController::class, 'update'])->name('profile.update');
        Route::get('/profile/password', [SuperAdminProfileController::class, 'password'])->name('profile.password');
        Route::put('/profile/password', [SuperAdminProfileController::class, 'updatePassword'])->name('profile.updatePassword');

        Route::get('supplier-produk', [SuperAdminSupplierProductController::class, 'index'])->name('supplier-produk.index');
        Route::get('supplier-produk/{id}', [SuperAdminSupplierProductController::class, 'show'])->name('supplier-produk.show');
        Route::post('supplier-produk/{id}/approve', [SuperAdminSupplierProductController::class, 'approve'])->name('supplier-produk.approve');
        Route::post('supplier-produk/{id}/reject', [SuperAdminSupplierProductController::class, 'reject'])->name('supplier-produk.reject');

        Route::get('pengeluaran', [PengeluaranController::class, 'index'])->name('pengeluaran.index');
        Route::get('pengeluaran/create', [PengeluaranController::class, 'create'])->name('pengeluaran.create');
        Route::post('pengeluaran', [PengeluaranController::class, 'store'])->name('pengeluaran.store');
        Route::get('pengeluaran/{id}/edit', [PengeluaranController::class, 'edit'])->name('pengeluaran.edit');
        Route::put('pengeluaran/{id}', [PengeluaranController::class, 'update'])->name('pengeluaran.update');
        Route::delete('pengeluaran/{id}', [PengeluaranController::class, 'destroy'])->name('pengeluaran.destroy');
        Route::get('pengeluaran/pdf',[PengeluaranController::class, 'exportPdf'])->name('pengeluaran.pdf');

        Route::get('gaji', [GajiController::class, 'index'])->name('gaji.index');
        Route::get('gaji/create', [GajiController::class, 'create'])->name('gaji.create');
        Route::post('gaji', [GajiController::class, 'store'])->name('gaji.store');
        Route::get('gaji/{id}/edit', [GajiController::class, 'edit'])->name('gaji.edit');
        Route::put('gaji/{id}', [GajiController::class, 'update'])->name('gaji.update');
        Route::delete('gaji/{id}', [GajiController::class, 'destroy'])->name('gaji.destroy');
        Route::get('gaji/pdf', [GajiController::class, 'exportPdf'])->name('gaji.pdf');
    });

Route::middleware(['auth','role:admin'])
    ->prefix('admin')->as('admin.')
    ->group(function () {
        Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');

        Route::resource('products', AdminProductController::class);

        Route::resource('promos', AdminPromoController::class);

        Route::get('/orders', [AdminOrderController::class, 'index'])->name('orders.index');
        Route::get('/orders/{order}', [AdminOrderController::class, 'show'])->name('orders.show');
        Route::put('/orders/{order}/status', [AdminOrderController::class, 'updateStatus'])->name('orders.updateStatus');
        Route::delete('/orders/{id}', [AdminOrderController::class, 'destroy'])->name('orders.destroy');

        Route::get('/shipping', [AdminShippingController::class, 'index'])->name('shipping.index');

        Route::get('/reviews', [AdminReviewController::class, 'index'])->name('reviews.index');

        // LAPORAN
        Route::get('/laporan/pengiriman', [LaporanPengirimanController::class, 'index'])->name('laporan.pengiriman.index');
        Route::get('/laporan/pengiriman/pdf',[LaporanPengirimanController::class, 'exportPdf'])->name('laporan.pengiriman-pdf');

        Route::get('/laporan/promo', [LaporanPromoController::class, 'index'])->name('laporan.promo.index');
        Route::get('/laporan/promo/pdf', [LaporanPromoController::class, 'exportPdf'])->name('laporan.promo-pdf');

        Route::get('/laporan/pesanan', [LaporanPesananController::class, 'index'])->name('laporan.pesanan.index');
        Route::get('/laporan/pesanan/pdf', [LaporanPesananController::class, 'exportPdf'])->name('laporan.pesanan-pdf');

        Route::get('/laporan/supplier-produk', [LaporanSupplierProdukController::class, 'index'])->name('laporan.supplier_produk.index');
        Route::get('/laporan/supplier-produk/pdf', [LaporanSupplierProdukController::class, 'exportPdf'])->name('laporan.supplier_produk-pdf');

        Route::get('/laporan/ulasan',[LaporanUlasanController::class, 'index'])->name('laporan.ulasan.index');
        Route::get('/laporan/ulasan/pdf',[LaporanUlasanController::class, 'exportPdf'])->name('laporan.ulasan.pdf');

        Route::get('/laporan/menu_terlaris', [LaporanMenuTerlarisController::class, 'index'])->name('laporan.menu_terlaris.index');
        Route::get('/laporan/menu_terlaris/pdf', [LaporanMenuTerlarisController::class, 'exportPdf'])->name('laporan.menu_terlaris-pdf');

        Route::get('/laporan/produk_terjual', [LaporanProdukTerjualController::class, 'index'])->name('laporan.produk_terjual.index');
        Route::get('/laporan/produk_terjual/pdf', [LaporanProdukTerjualController::class, 'exportPdf'])->name('laporan.produk_terjual-pdf');

        Route::get('/laporan/stok_barang', [LaporanStokBarangController::class, 'index'])->name('laporan.stok_barang.index');
        Route::get('/laporan/stok_barang/pdf', [LaporanStokBarangController::class, 'exportPdf'])->name('laporan.stok_barang-pdf');

        Route::get('/laporan/pendapatan', [LaporanPendapatanController::class, 'index'])->name('laporan.pendapatan.index');
        Route::get('/laporan/pendapatan/pdf', [LaporanPendapatanController::class, 'exportPdf'])->name('laporan.pendapatan-pdf');

        Route::get('laporan/laba-rugi', [LaporanLabaRugiController::class, 'index'])->name('laporan.laba_rugi.index');
        Route::get('laporan/laba-rugi/pdf', [LaporanLabaRugiController::class, 'exportPdf'])->name('laporan.laba_rugi-pdf');
    });

Route::middleware(['auth','role:supplier'])
    ->prefix('supplier')->as('supplier.')
    ->group(function () {
        Route::get('/', [SupplierDashboardController::class, 'index'])->name('dashboard');

        Route::get('produk', [SupplierProductController::class, 'index'])->name('produk.index');
        Route::get('produk/create', [SupplierProductController::class, 'create'])->name('produk.create');
        Route::post('produk', [SupplierProductController::class, 'store'])->name('produk.store');
        Route::get('produk/{id}/edit', [SupplierProductController::class, 'edit'])->name('produk.edit');
        Route::put('produk/{id}', [SupplierProductController::class, 'update'])->name('produk.update');
        Route::delete('produk/{id}', [SupplierProductController::class, 'destroy'])->name('produk.destroy');

        Route::get('/report', [SupplierReportController::class, 'index'])->name('report.index');

        Route::get('profile', [SupplierProfileController::class, 'index'])->name('profile.index');
        Route::get('profile/edit', [SupplierProfileController::class, 'edit'])->name('profile.edit');
        Route::put('profile/update', [SupplierProfileController::class, 'update'])->name('profile.update');
    });

Route::middleware(['auth','role:delivery'])
    ->prefix('delivery')->as('delivery.')
    ->group(function () {
        Route::get('/', [DeliveryDashboardController::class, 'index'])->name('dashboard');

        Route::get('orders', [UserDeliveryController::class, 'index'])->name('orders.index');
        Route::get('orders/{order}', [UserDeliveryController::class, 'show'])->name('orders.show');
        Route::post('orders/{order}/done', [UserDeliveryController::class, 'markAsDone'])->name('orders.done');

        Route::get('reviews', [DeliveryReviewController::class, 'index'])->name('reviews.index');

        Route::get('/profile', [DeliveryProfileController::class, 'index'])->name('profile.index');
        Route::get('/profile/edit', [DeliveryProfileController::class, 'edit'])->name('profile.edit');
        Route::put('/profile/update', [DeliveryProfileController::class, 'update'])->name('profile.update');

        Route::get('report', [DeliveryReportController::class, 'index'])->name('report.index');
        Route::get('report/export-pdf', [DeliveryReportController::class, 'exportPdf'])->name('report.exportPdf');
    });

Route::middleware(['auth','role:customer'])
    ->prefix('customer')->as('customer.')
    ->group(function () {
        Route::get('/', [CustomerDashboardController::class, 'index'])->name('dashboard');

        Route::get('products', [CustomerProductController::class, 'index'])->name('products.index');
        Route::get('products/{slug}', [CustomerProductController::class, 'show'])->name('products.show');

        Route::get('cart', [CustomerCartController::class, 'index'])->name('cart.index');
        Route::post('cart/add', [CustomerCartController::class, 'add'])->name('cart.add');
        Route::patch('cart/update/{cart}', [CustomerCartController::class, 'update'])->name('cart.update');
        Route::delete('cart/remove/{cart}', [CustomerCartController::class, 'remove'])->name('cart.remove');

        Route::post('/cart/checkout', [CheckoutController::class, 'prepare'])->name('checkout.prepare');
        Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
        Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');

        Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
        Route::get('/orders/{order}', [OrderController::class, 'show'])->name('orders.show');

        Route::get('/reviews', [ReviewController::class, 'index'])->name('reviews.index');
        Route::get('reviews/create/{order}/{product_id}/{type}', [ReviewController::class, 'create'])->name('reviews.create');
        Route::post('reviews/store', [ReviewController::class, 'store'])->name('reviews.store');
        Route::get('reviews/delivery/{order}', [ReviewController::class, 'deliveryReview'])->name('reviews.delivery');
        Route::post('reviews/delivery/store', [ReviewController::class, 'storeDelivery'])->name('reviews.delivery.store');
        Route::get('reviews/edit/{id}', [ReviewController::class, 'edit'])->name('reviews.edit');
        Route::put('reviews/update/{id}', [ReviewController::class, 'update'])->name('reviews.update');
        Route::delete('reviews/destroy/{id}', [ReviewController::class, 'destroy'])->name('reviews.destroy');

        Route::get('reviews/delivery/edit/{id}', [ReviewController::class, 'editDelivery'])->name('reviews.delivery.edit');
        Route::put('reviews/delivery/update/{id}', [ReviewController::class, 'updateDelivery'])->name('reviews.delivery.update');
        Route::delete('reviews/delivery/destroy/{id}', [ReviewController::class, 'destroyDelivery'])->name('reviews.delivery.destroy');


        Route::get('/favorit', [CustomerFavoritController::class, 'index'])->name('favorit.index');
        Route::post('/favorit', [CustomerFavoritController::class, 'store'])->name('favorit.store');
        Route::delete('/favorit/{favorit}', [CustomerFavoritController::class, 'destroy'])->name('favorit.destroy');

        Route::get('/informasi', [InformationController::class, 'index'])->name('informasi.index');

        Route::get('/profile', [CustomerProfileController::class, 'index'])->name('profile.index');
        Route::get('/profile/edit', [CustomerProfileController::class, 'edit'])->name('profile.edit');
        Route::put('/profile/update', [CustomerProfileController::class, 'update'])->name('profile.update');
        Route::get('/profile/password', [CustomerProfileController::class, 'password'])->name('profile.password');
        Route::put('/profile/update-password', [CustomerProfileController::class, 'updatePassword'])->name('profile.updatePassword');
    });
