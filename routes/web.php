<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\VehicleController;
use App\Http\Controllers\SellerController;
use App\Http\Controllers\AdminController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

Route::get('/', [VehicleController::class, 'home'])->name('home');

// Rutas públicas
Route::get('/vehiculos', [VehicleController::class, 'index'])->name('vehicles.index');
Route::get('/vehiculos/{id}', [VehicleController::class, 'show'])->name('vehicles.show');

// Preview visual premium: Opcion 2 Rodar X
Route::prefix('opcion-2')->name('premium.')->group(function () {
    Route::get('/', [VehicleController::class, 'premiumHome'])->name('home');
    Route::get('/vehiculos', [VehicleController::class, 'premiumIndex'])->name('vehicles.index');
    Route::get('/vehiculos/{id}', [VehicleController::class, 'premiumShow'])->name('vehicles.show');
    Route::get('/vendedor/carga', [SellerController::class, 'premiumCreate'])->name('seller.create');
    Route::get('/vendedor/dashboard', [SellerController::class, 'premiumDashboard'])->name('seller.dashboard');
    Route::get('/vendedor/plan', [SellerController::class, 'premiumPlan'])->name('seller.plan');
    Route::get('/admin', [AdminController::class, 'premiumDashboard'])->name('admin.dashboard');
});

// Dashboard general: redirige según el rol del usuario
Route::get('/dashboard', function () {
    $user = Auth::user();

    if ($user && $user->role === 'admin') {
        return redirect()->route('admin.dashboard');
    }

    return redirect()->route('seller.dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// Rutas protegidas
Route::middleware(['auth'])->group(function () {

    // Panel vendedor
    Route::get('/vendedor/panel', [SellerController::class, 'dashboard'])->name('seller.dashboard');
    Route::get('/vendedor/mi-plan', [SellerController::class, 'plan'])->name('seller.plan');
    Route::get('/vendedor/metrics', [SellerController::class, 'metrics'])->name('seller.metrics');
    Route::get('/vendedor/vehiculos/crear', [SellerController::class, 'create'])->name('seller.vehicles.create');
    Route::post('/vendedor/vehiculos', [SellerController::class, 'store'])->name('seller.vehicles.store');

    // Panel administrador
    Route::get('/admin/panel', function () {
        $user = Auth::user();

        if (!$user || $user->role !== 'admin') {
            return redirect()->route('seller.dashboard');
        }

        return app(AdminController::class)->dashboard();
    })->name('admin.dashboard');

    // Perfil de usuario Breeze
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
