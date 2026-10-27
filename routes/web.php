<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController; 
use App\Http\Controllers\ProductController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\PurchaseOrderController;
use App\Http\Controllers\PosController;
use App\Http\Controllers\WarrantyController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\ManagerController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AuditLogController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\DashboardController;

Route::get('/', function () {
    return redirect('/login');
});

// Guest Routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

// Authenticated Routes
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/api/dashboard/chart', [DashboardController::class, 'chartApi'])->name('dashboard.chartApi');

    // Master Data Routes
    Route::get('/master/categories', [CategoryController::class, 'index'])->name('categories.index');
    Route::post('/master/categories', [CategoryController::class, 'store'])->name('categories.store');
    Route::delete('/master/categories/{id}', [CategoryController::class, 'destroy'])->name('categories.destroy');

    Route::get('/master/products', [ProductController::class, 'index'])->name('products.index');
    Route::post('/master/products', [ProductController::class, 'store'])->name('products.store');
    Route::delete('/master/products/{id}', [ProductController::class, 'destroy'])->name('products.destroy');

    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Supplier Routes
    Route::get('/procurement/suppliers', [SupplierController::class, 'index'])->name('suppliers.index');
    Route::post('/procurement/suppliers', [SupplierController::class, 'store'])->name('suppliers.store');
    Route::delete('/procurement/suppliers/{id}', [SupplierController::class, 'destroy'])->name('suppliers.destroy');

    // Purchase Order Routes
    Route::get('/procurement/po', [PurchaseOrderController::class, 'index'])->name('po.index');
    Route::post('/procurement/po', [PurchaseOrderController::class, 'store'])->name('po.store');
    Route::get('/procurement/po/{id}', [PurchaseOrderController::class, 'show'])->name('po.show');
    Route::post('/procurement/po/{id}/receive', [PurchaseOrderController::class, 'receive'])->name('po.receive');

    // POS & Rakit PC Routes
    Route::get('/pos', [PosController::class, 'index'])->name('pos.index');
    Route::post('/pos', [PosController::class, 'store'])->name('pos.store');
    Route::get('/pos/invoice/{id}', [PosController::class, 'invoice'])->name('pos.invoice');

    // Cek Garansi SN Routes
    Route::get('/warranty', [WarrantyController::class, 'index'])->name('warranty.index');

    // Service Department Routes
    Route::get('/services', [ServiceController::class, 'index'])->name('service.index');
    Route::post('/services', [ServiceController::class, 'store'])->name('service.store');
    Route::get('/services/{id}', [ServiceController::class, 'show'])->name('service.show');
    Route::post('/services/{id}/status', [ServiceController::class, 'updateStatus'])->name('service.updateStatus');
    Route::post('/services/{id}/parts', [ServiceController::class, 'addPart'])->name('service.addPart');
    Route::get('/services/{id}/print-sttp', [ServiceController::class, 'printSttp'])->name('service.printSttp');
    Route::get('/services/{id}/invoice', [ServiceController::class, 'invoice'])->name('service.invoice');

    // Manager & Executive Routes
    Route::get('/manager/reports', [ReportController::class, 'index'])->name('manager.reports');
    Route::get('/manager/approvals', [ManagerController::class, 'approvals'])->name('manager.approvals');

    // System Administrator Routes
    Route::get('/admin/users', [UserController::class, 'index'])->name('users.index');
    Route::post('/admin/users', [UserController::class, 'store'])->name('users.store');
    Route::post('/admin/users/{id}/toggle', [UserController::class, 'toggleStatus'])->name('users.toggle');
    Route::post('/admin/users/{id}/reset-password', [UserController::class, 'resetPassword'])->name('users.resetPassword');

    Route::get('/admin/audit-logs', [AuditLogController::class, 'index'])->name('audit.index');
    Route::get('/admin/settings', [SettingController::class, 'index'])->name('settings.index');
    Route::post('/admin/settings', [SettingController::class, 'update'])->name('settings.update');
});