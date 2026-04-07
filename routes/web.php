<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
// Admin Controllers
use App\Http\Controllers\Admin\DashboardController as AdminDashboard;
use App\Http\Controllers\Admin\UserController as AdminUser;
use App\Http\Controllers\Admin\SettingController;

// Manager Controllers
use App\Http\Controllers\Manager\DashboardController as ManagerDashboard;
use App\Http\Controllers\Manager\BuildingController;
use App\Http\Controllers\Manager\RoomController;
use App\Http\Controllers\Manager\ContractController as ManagerContract;
use App\Http\Controllers\Manager\BillingController;
use App\Http\Controllers\Manager\MaintenanceController as ManagerMaintenance;

// Student Controllers
use App\Http\Controllers\Student\DashboardController as StudentDashboard;
use App\Http\Controllers\Student\RegistrationController;
use App\Http\Controllers\Student\InvoiceController;
use App\Http\Controllers\Student\MaintenanceController as StudentMaintenance;
use App\Http\Controllers\Student\PaymentController;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Route Dashboard chung (sẽ redirect dựa trên role)
    Route::get('/dashboard', function (\Illuminate\Http\Request $request) {
        $role = $request->user()->role;
        if ($role === 'admin')
            return redirect()->route('admin.dashboard');
        if ($role === 'manager')
            return redirect()->route('manager.dashboard');
        return redirect()->route('student.dashboard');
    })->name('dashboard');

    Route::post('/notifications/mark-all-read', function () {
        auth()->user()->unreadNotifications->markAsRead();
        return back();
    })->name('notifications.markAllRead');
});

// Admin Routes
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboard::class, 'index'])->name('dashboard');
    Route::get('/dashboard/export', [AdminDashboard::class, 'export'])->name('dashboard.export');
    Route::resource('users', AdminUser::class);
    Route::get('/settings', [SettingController::class, 'index'])->name('settings.index');
    Route::post('/settings', [SettingController::class, 'store'])->name('settings.store');
});

// Manager Routes
Route::middleware(['auth', 'role:manager,admin'])->prefix('manager')->name('manager.')->group(function () {
    Route::get('/dashboard', [ManagerDashboard::class, 'index'])->name('dashboard');
    Route::resource('buildings', BuildingController::class);
    Route::resource('rooms', RoomController::class);
    Route::post('rooms/{room}/generate-beds', [RoomController::class, 'generateBeds'])->name('rooms.generate_beds');

    // Contracts
    Route::resource('contracts', ManagerContract::class);
    Route::post('/contracts/{contract}/approve', [ManagerContract::class, 'approve'])->name('contracts.approve');
    Route::post('/contracts/{contract}/cancel', [ManagerContract::class, 'cancel'])->name('contracts.cancel');

    // Billing & Monthly Usage
    Route::get('/billing', [BillingController::class, 'index'])->name('billing.index');
    Route::post('/billing/save-usage', [BillingController::class, 'saveUsage'])->name('billing.save_usage');
    Route::post('/billing/generate', [BillingController::class, 'generate'])->name('billing.generate');
    Route::delete('/billing/invoices/{invoice}', [BillingController::class, 'destroyInvoice'])->name('billing.invoice.destroy');
    Route::delete('/billing/invoices-month', [BillingController::class, 'destroyMonthInvoices'])->name('billing.invoices.destroy_month');

    // Maintenance
    Route::resource('maintenance', ManagerMaintenance::class);
    Route::post('/maintenance/{maintenance}/resolve', [ManagerMaintenance::class, 'resolve'])->name('maintenance.resolve');
});

// Student Routes
Route::middleware(['auth', 'role:student'])->prefix('student')->name('student.')->group(function () {
    Route::get('/dashboard', [StudentDashboard::class, 'index'])->name('dashboard');

    // Registration
    Route::get('/registration', [RegistrationController::class, 'index'])->name('registration.index');
    Route::post('/registration', [RegistrationController::class, 'store'])->name('registration.store');

    // Contracts
    Route::get('/contracts', [\App\Http\Controllers\Student\ContractController::class, 'index'])->name('contracts.index');

    // Invoices
    Route::get('/invoices', [InvoiceController::class, 'index'])->name('invoices.index');
    Route::get('/invoices/{invoice}', [InvoiceController::class, 'show'])->name('invoices.show');

    // Maintenance
    Route::get('/maintenance', [StudentMaintenance::class, 'index'])->name('maintenance.index');
    Route::resource('maintenance', StudentMaintenance::class);

    // Payment
    // Payment Implementation Routes
    Route::get('/invoices/{invoice}/payment', [PaymentController::class, 'init'])->name('payment.init');
    Route::get('/payment/payos-return', [PaymentController::class, 'payosReturn'])->name('payment.return');
    Route::get('/payment/payos-cancel', [PaymentController::class, 'payosCancel'])->name('payment.cancel');
});

require __DIR__ . '/auth.php';

// Public Webhook for PayOS Server-to-Server
Route::post('/payment/payos-webhook', [\App\Http\Controllers\Student\PaymentController::class, 'payosWebhook'])->name('payment.webhook');
