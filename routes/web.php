<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\MeterController;
use App\Http\Controllers\ReadingController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\ClientDashboardController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth', 'role:administrador'])->group(function () {
    Route::get('/admin', function () {
        return view('admin.dashboard');
    })->name('admin.dashboard');
});

Route::middleware(['auth', 'role:administrador|lector'])->group(function () {
    Route::get('/admin/meters', [MeterController::class, 'index'])->name('admin.meters.index');
    Route::get('/admin/meters/create', [MeterController::class, 'create'])->name('admin.meters.create');
    Route::post('/admin/meters', [MeterController::class, 'store'])->name('admin.meters.store');
});

Route::middleware(['auth', 'role:lector|administrador'])->group(function () {
    Route::get('/admin/readings/create', [ReadingController::class, 'create'])->name('admin.readings.create');
    Route::post('/admin/readings/lookup', [ReadingController::class, 'lookup'])->name('admin.readings.lookup');
    Route::post('/admin/readings', [ReadingController::class, 'store'])->name('admin.readings.store');
    Route::get('/admin/meters/{meter}/readings', [ReadingController::class, 'show'])->name('admin.meters.readings');
});

Route::get('/admin/readings/create/{meter}', [ReadingController::class, 'createForMeter'])
    ->name('admin.readings.create.for.meter');


Route::middleware(['auth', 'role:administrador'])->group(function () {
    Route::post('/admin/invoices/generate', function () {
        \Artisan::call('invoices:generate');
        return redirect()->route('admin.invoices.index')
            ->with('success', 'Facturas generadas correctamente.');
    })->name('admin.invoices.generate');

    Route::get('/admin/invoices', function () {
        $invoices = \App\Models\Invoice::with(['user', 'meter'])->latest()->get();
        return view('admin.invoices.index', compact('invoices'));
    })->name('admin.invoices.index');
});

Route::middleware(['auth', 'role:administrador'])->group(function () {
    Route::get('/admin/clients', [ClientController::class, 'index'])->name('admin.clients.index');
    Route::get('/admin/clients/create', [ClientController::class, 'create'])->name('admin.clients.create');
    Route::post('/admin/clients', [ClientController::class, 'store'])->name('admin.clients.store');
});


Route::middleware(['auth', 'role:cliente'])->group(function () {
    Route::get('/client', [ClientDashboardController::class, 'index'])->name('client.dashboard');
    Route::get('/client/invoices', [ClientDashboardController::class, 'invoices'])->name('client.invoices');
    Route::get('/client/invoices/{invoice}/print', [ClientDashboardController::class, 'printInvoice'])
        ->name('client.invoices.print');
});

require __DIR__ . '/auth.php';
