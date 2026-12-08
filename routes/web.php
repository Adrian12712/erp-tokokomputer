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
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\FinanceController;
use App\Http\Controllers\HrController;

// ==========================================
// 1. Root & Guest Routes (Belum Login)
// ==========================================
Route::get('/', function () {
    return redirect()->route('login');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

// ==========================================
// 2. Authenticated Routes (Harus Login & Terproteksi RBAC)
// ==========================================
Route::middleware('auth')->group(function () {

    // --- Rute Umum (Bisa Diakses Semua Role yang Login) ---
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/api/dashboard/chart', [DashboardController::class, 'chartApi'])->name('dashboard.chartApi');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/warranty', [WarrantyController::class, 'index'])->name('warranty.index');
    Route::post('/approvals/request', [ManagerController::class, 'storeApprovalRequest'])->name('approvals.request');


    // --- Group 1: System Administrator (Khusus ADMIN) ---
    Route::middleware('role:ADMIN')->group(function () {
        Route::get('/admin/users', [UserController::class, 'index'])->name('users.index');
        Route::post('/admin/users', [UserController::class, 'store'])->name('users.store');
        Route::post('/admin/users/{id}/toggle', [UserController::class, 'toggleStatus'])->name('users.toggle');
        Route::post('/admin/users/{id}/reset-password', [UserController::class, 'resetPassword'])->name('users.resetPassword');

        Route::get('/admin/audit-logs', [AuditLogController::class, 'index'])->name('audit.index');
        Route::get('/admin/settings', [SettingController::class, 'index'])->name('settings.index');
        Route::post('/admin/settings', [SettingController::class, 'update'])->name('settings.update');
        
    });

    // --- Group 2: Executive & Manager (ADMIN, MANAGER) ---
    Route::middleware('role:ADMIN,MANAGER')->group(function () {
        Route::get('/manager/reports', [ReportController::class, 'index'])->name('manager.reports');
        Route::post('/manager/approvals/{id}/update', [ManagerController::class, 'updateStatus'])->name('manager.approvals.update');
        Route::get('/manager/finance', [FinanceController::class, 'index'])->name('finance.index');
        Route::post('/manager/finance/expenses', [FinanceController::class, 'storeExpense'])->name('finance.expenses.store');
        Route::post('/manager/finance/po/{id}/pay', [FinanceController::class, 'payPurchaseOrder'])->name('finance.po.pay');
        Route::get('/manager/approvals', [ManagerController::class, 'approvals'])->name('manager.approvals');
    Route::post('/manager/approvals/{id}/approve', [ManagerController::class, 'approve'])->name('manager.approvals.approve');
    Route::post('/manager/approvals/{id}/reject', [ManagerController::class, 'reject'])->name('manager.approvals.reject');
    });

    // --- Group 3: Master Data & Pengadaan Gudang (ADMIN, GUDANG, MANAGER) ---
    Route::middleware('role:ADMIN,GUDANG,MANAGER')->group(function () {
        // Master Categories
        Route::get('/master/categories', [CategoryController::class, 'index'])->name('categories.index');
        Route::post('/master/categories', [CategoryController::class, 'store'])->name('categories.store');
        Route::delete('/master/categories/{id}', [CategoryController::class, 'destroy'])->name('categories.destroy');

        // Master Products
        Route::get('/master/products', [ProductController::class, 'index'])->name('products.index');
        Route::post('/master/products', [ProductController::class, 'store'])->name('products.store');
        Route::delete('/master/products/{id}', [ProductController::class, 'destroy'])->name('products.destroy');

        // Suppliers
        Route::get('/procurement/suppliers', [SupplierController::class, 'index'])->name('suppliers.index');
        Route::post('/procurement/suppliers', [SupplierController::class, 'store'])->name('suppliers.store');
        Route::delete('/procurement/suppliers/{id}', [SupplierController::class, 'destroy'])->name('suppliers.destroy');

        // Purchase Orders
        Route::get('/procurement/po', [PurchaseOrderController::class, 'index'])->name('po.index');
        Route::post('/procurement/po', [PurchaseOrderController::class, 'store'])->name('po.store');
        Route::get('/procurement/po/{id}', [PurchaseOrderController::class, 'show'])->name('po.show');
        Route::post('/procurement/po/{id}/receive', [PurchaseOrderController::class, 'receive'])->name('po.receive');
    });

    // --- Group 4: Modul POS & Rakit PC (ADMIN, KASIR, MANAGER) ---
    Route::middleware('role:ADMIN,KASIR,MANAGER')->group(function () {
        Route::get('/pos', [PosController::class, 'index'])->name('pos.index');
        Route::post('/pos', [PosController::class, 'store'])->name('pos.store');
        Route::post('/pos/checkout', [PosController::class, 'store'])->name('pos.checkout'); // Support alias pos.checkout
        Route::get('/pos/invoice/{id}', [PosController::class, 'invoice'])->name('pos.invoice');
    });

    // --- Group 5: Service Department (ADMIN, TEKNISI, MANAGER) ---
    Route::middleware('role:ADMIN,TEKNISI,MANAGER')->group(function () {
        Route::get('/service', [ServiceController::class, 'index']); // Support URL tunggal /service
        Route::get('/services', [ServiceController::class, 'index'])->name('service.index');
        Route::post('/services', [ServiceController::class, 'store'])->name('service.store');
        Route::get('/services/{id}', [ServiceController::class, 'show'])->name('service.show');
        Route::post('/services/{id}/status', [ServiceController::class, 'updateStatus'])->name('service.updateStatus');
        Route::post('/services/{id}/parts', [ServiceController::class, 'addPart'])->name('service.addPart');
        Route::get('/services/{id}/print-sttp', [ServiceController::class, 'printSttp'])->name('service.printSttp');
        Route::get('/services/{id}/invoice', [ServiceController::class, 'invoice'])->name('service.invoice');
    });

    // --- Group 6: Customer Relationship Management (CRM) ---
    Route::middleware('role:ADMIN,KASIR,TEKNISI,MANAGER')->group(function () {
        Route::get('/crm/customers', [CustomerController::class, 'index'])->name('customers.index');
        Route::post('/crm/customers', [CustomerController::class, 'store'])->name('customers.store');
        Route::get('/crm/customers/{id}', [CustomerController::class, 'show'])->name('customers.show');
        Route::put('/crm/customers/{id}', [CustomerController::class, 'update'])->name('customers.update');
    });

    // --- Group 7: Human Resources (Absensi Semua Staff & Rekap Payroll Manager/Admin) ---
    Route::get('/hr', [HrController::class, 'index'])->name('hr.index');
    Route::post('/hr/clock-in', [HrController::class, 'clockIn'])->name('hr.clockIn');
    Route::post('/hr/clock-out', [HrController::class, 'clockOut'])->name('hr.clockOut');
    Route::middleware('role:ADMIN,MANAGER')->group(function () {
        Route::put('/hr/employees/{id}/compensation', [HrController::class, 'updateCompensation'])->name('hr.updateCompensation');
    });

});