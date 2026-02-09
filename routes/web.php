<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ReservationController;
use App\Http\Controllers\ReservationistController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\GuestController;

Route::get('/', function () {
    return view('welcome');
});

// Keep Breeze authentication routes
require __DIR__.'/auth.php';

// General Dashboard Route (redirects based on role)
Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('dashboard', function () {
        $user = auth()->user();
        
        return match($user->role) {
            'admin' => redirect()->route('admin.dashboard'),
            'member' => redirect()->route('member.dashboard'),
            default => redirect()->route('guest.dashboard'),
        };
    })->name('dashboard');
});


// Admin Routes
Route::middleware(['auth', 'verified', 'role:admin'])->prefix('admin')->group(function () {
    Route::get('dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
    Route::get('profile', [AdminController::class, 'profile'])->name('admin.profile');
    Route::put('profile', [AdminController::class, 'updateProfile'])->name('admin.profile.update');
    Route::get('users', [AdminController::class, 'users'])->name('admin.users');
    Route::get('users/create', [AdminController::class, 'createUser'])->name('admin.users.create');
    Route::post('users', [AdminController::class, 'storeUser'])->name('admin.users.store');
    Route::get('users/{user}/edit', [AdminController::class, 'editUser'])->name('admin.users.edit');
    Route::get('users/{user}/view', [AdminController::class, 'viewUser'])->name('admin.users.view');
    Route::put('users/{user}', [AdminController::class, 'updateUser'])->name('admin.users.update');
    Route::delete('users/{user}', [AdminController::class, 'deleteUser'])->name('admin.users.delete');

    // Reservation Management Routes
    Route::resource('reservations', ReservationController::class)->except(['show']);
    
    // Reservationist Management Routes
    Route::resource('reservationists', ReservationistController::class)->except(['show']);
});

// Member Routes
Route::middleware(['auth', 'verified', 'role:member'])->prefix('member')->group(function () {
    Route::get('dashboard', [MemberController::class, 'dashboard'])->name('member.dashboard');
    Route::get('profile', [MemberController::class, 'profile'])->name('member.profile');
    Route::put('profile', [MemberController::class, 'updateProfile'])->name('member.profile.update');
    Route::resource('events', \App\Http\Controllers\Member\EventController::class);
});

// Guest Routes
Route::middleware(['auth', 'verified', 'role:guest'])->prefix('guest')->group(function () {
    Route::get('dashboard', [GuestController::class, 'dashboard'])->name('guest.dashboard');
    Route::get('profile', [GuestController::class, 'profile'])->name('guest.profile');
    Route::put('profile', [GuestController::class, 'updateProfile'])->name('guest.profile.update');
});
