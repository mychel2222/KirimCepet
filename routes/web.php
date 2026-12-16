<?php

use App\Http\Controllers\Admin\CourierController as AdminCourierController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\ReportController as AdminReportController;
use App\Http\Controllers\Admin\ShipmentController as AdminShipmentController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Customer\CreateShipmentController as CustomerCreateShipmentController;
use App\Http\Controllers\Customer\DashboardController as CustomerDashboardController;
use App\Http\Controllers\Customer\ShipmentController as CustomerShipmentController;
use App\Http\Controllers\TrackingController;
use App\Models\Shipment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::get('/cek-resi', function (Request $request) {
    $trackingNumber = trim((string) $request->query('tracking_number', ''));

    if ($trackingNumber === '') {
        return response()->json(['found' => false]);
    }

    try {
        $shipment = Shipment::query()
            ->with('logs')
            ->where('tracking_number', $trackingNumber)
            ->first();
    } catch (Throwable) {
        return response()->json(['found' => false]);
    }

    if (! $shipment) {
        return response()->json(['found' => false]);
    }

    $latestLog = $shipment->logs->last();

    return response()->json([
        'found' => true,
        'tracking_number' => $shipment->tracking_number,
        'status' => $shipment->status,
        'sender_city' => $shipment->sender_city,
        'recipient_city' => $shipment->recipient_city,
        'service_type' => $shipment->service_type,
        'latest_description' => $latestLog?->description ?? 'Status terakhir: '.$shipment->status,
    ]);
})->name('tracking.lookup');

Route::prefix('lacak')->name('tracking.')->group(function (): void {
    Route::get('/', [TrackingController::class, 'index'])
        ->name('index');

    Route::get('/cari', [TrackingController::class, 'search'])
        ->name('search');
});

Route::middleware('guest')->group(function (): void {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->name('login.attempt');

    Route::get('/admin/login', [LoginController::class, 'showAdminLoginForm'])->name('admin.login');
    Route::post('/admin/login', [LoginController::class, 'adminLogin'])->name('admin.login.attempt');

    Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
    Route::post('/register', [RegisterController::class, 'register'])->name('register.store');
});

Route::middleware('auth')->group(function (): void {
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

    Route::get('/dashboard', function (Request $request) {
        return redirect()->route($request->user()->dashboardRoute());
    })->name('dashboard');
});

Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function (): void {
        Route::get('/dashboard', AdminDashboardController::class)->name('dashboard');

        Route::get('/reports', [AdminReportController::class, 'index'])->name('reports.index');
        Route::get('/reports/export', [AdminReportController::class, 'export'])->name('reports.export');

        Route::get('/shipments', [AdminShipmentController::class, 'index'])->name('shipments.index');
        Route::get('/shipments/{shipment}', [AdminShipmentController::class, 'show'])->name('shipments.show');
        Route::patch('/shipments/{shipment}/status', [AdminShipmentController::class, 'updateStatus'])->name('shipments.update-status');
        Route::patch('/shipments/{shipment}/courier', [AdminShipmentController::class, 'assignCourier'])->name('shipments.assign-courier');

        Route::get('/couriers', [AdminCourierController::class, 'index'])->name('couriers.index');
        Route::get('/couriers/create', [AdminCourierController::class, 'create'])->name('couriers.create');
        Route::post('/couriers', [AdminCourierController::class, 'store'])->name('couriers.store');
        Route::get('/couriers/{courier}/edit', [AdminCourierController::class, 'edit'])->name('couriers.edit');
        Route::put('/couriers/{courier}', [AdminCourierController::class, 'update'])->name('couriers.update');
        Route::patch('/couriers/{courier}/status', [AdminCourierController::class, 'updateStatus'])->name('couriers.update-status');
        Route::delete('/couriers/{courier}', [AdminCourierController::class, 'destroy'])->name('couriers.destroy');
    });

Route::middleware(['auth', 'role:customer'])
    ->prefix('customer')
    ->name('customer.')
    ->group(function (): void {
        Route::get('/dashboard', [CustomerDashboardController::class, 'index'])->name('dashboard');
        Route::post('/shipments', [CustomerShipmentController::class, 'store'])->name('shipments.store');
        Route::get('/pengiriman/buat', [CustomerCreateShipmentController::class, 'create'])->name('pengiriman.create');
        Route::post('/pengiriman/buat', [CustomerCreateShipmentController::class, 'store'])->name('pengiriman.store');
    });
