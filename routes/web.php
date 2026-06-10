<?php

use App\Http\Controllers\AboutController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\FaqController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\ReportController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/products',        [ProductController::class, 'index'])->name('products.index');
Route::get('/products/{slug}', [ProductController::class, 'show'])->name('products.show');
Route::get('/order/create',    [OrderController::class, 'create'])->name('order.create');
Route::post('/order',          [OrderController::class, 'store'])->name('order.store');
Route::get('/order/payment/{orderNumber}',  [OrderController::class, 'payment'])->name('order.payment');
Route::post('/order/payment/{orderNumber}', [OrderController::class, 'uploadProof'])->name('order.upload-proof');
Route::get('/order-success/{orderNumber}',  [OrderController::class, 'success'])->name('order.success');

Route::get('/track', function () {
    $orderNumber = request('order');
    $order = null;
    if ($orderNumber) {
        $order = \App\Models\Order::with('orderItems.product')
            ->where('order_number', strtoupper($orderNumber))
            ->first();
    }
    return view('track.index', compact('order'));
})->name('track');

Route::get('/about',    [AboutController::class,   'index'])->name('about');
Route::get('/faq',      [FaqController::class,     'index'])->name('faq');
Route::get('/contact',  [ContactController::class, 'index'])->name('contact');
Route::post('/contact', [ContactController::class, 'send'])->name('contact.send');

Route::middleware('auth')->group(function () {
    Route::get('/profile',    [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile',  [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::prefix('admin')->middleware(['auth', 'admin'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');

    Route::get('/orders',           [AdminOrderController::class, 'index'])->name('admin.orders.index');
    Route::get('/orders/{id}/edit', [AdminOrderController::class, 'edit'])->name('admin.orders.edit');
    Route::put('/orders/{id}',      [AdminOrderController::class, 'update'])->name('admin.orders.update');

    Route::get('/products',           [AdminProductController::class, 'index'])->name('admin.products.index');
    Route::get('/products/create',    [AdminProductController::class, 'create'])->name('admin.products.create');
    Route::post('/products',          [AdminProductController::class, 'store'])->name('admin.products.store');
    Route::get('/products/{id}/edit', [AdminProductController::class, 'edit'])->name('admin.products.edit');
    Route::put('/products/{id}',      [AdminProductController::class, 'update'])->name('admin.products.update');
    Route::delete('/products/{id}',   [AdminProductController::class, 'destroy'])->name('admin.products.destroy');

    Route::get('/reports',            [ReportController::class, 'index'])->name('admin.reports.index');
    Route::get('/reports/export/csv', [ReportController::class, 'exportCsv'])->name('admin.reports.export.csv');
    Route::get('/reports/export/pdf', [ReportController::class, 'exportPdf'])->name('admin.reports.export.pdf');
});

require __DIR__.'/auth.php';
