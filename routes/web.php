<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PatientController;
use App\Http\Controllers\DoctorController;
use App\Http\Controllers\InventoryController;
use App\Http\Controllers\AppointmentController;
use Illuminate\Support\Facades\Route;
use App\Models\Doctor;
use App\Models\Inventory;
use App\Models\Appointment;

Route::get('/', function () { 
    return view('welcome'); 
});

Route::middleware(['auth', 'verified'])->group(function () {
    
    // Dashboard Logic
    Route::get('/dashboard', function () {
        return view('dashboard', [
            'appointmentCount' => Appointment::count(),
            'doctorCount' => Doctor::count(),
            // Automatically flags items hitting the reorder threshold
            'lowStockCount' => Inventory::where('stock_level', '<=', 10)->count(),
        ]);
    })->name('dashboard');

    // Profile Management
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // CRUD Resource Controllers
    Route::resource('patients', PatientController::class);
    Route::resource('doctors', DoctorController::class);
    Route::resource('appointments', AppointmentController::class);
    Route::resource('inventory', InventoryController::class);

    // Resource Consumption Logic
    // This allows linking supply usage to a specific appointment
    Route::post('/inventory/consume', [InventoryController::class, 'storeUsage'])->name('inventory.consume');

});

require __DIR__.'/auth.php';