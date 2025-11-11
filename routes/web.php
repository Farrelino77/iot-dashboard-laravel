<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\UserManagementController;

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
    Route::middleware(['auth', 'admin'])->prefix('admin')->as('admin.')->group(function () {

    // (GET) /admin/dashboard
    // Menggantikan admin/dashboard.php
    Route::get('/dashboard', [UserManagementController::class, 'index'])->name('dashboard');

    // (GET) /admin/users/create
    // Menggantikan admin/add_user.php
    Route::get('/users/create', [UserManagementController::class, 'create'])->name('users.create');

    // (POST) /admin/users
    // Menggantikan admin/save_user.php
    Route::post('/users', [UserManagementController::class, 'store'])->name('users.store');

    // (DELETE) /admin/users/{id}
    // Menggantikan admin/delete_user.php
    Route::delete('/users/{id}', [UserManagementController::class, 'destroy'])->name('users.destroy');

});
});

require __DIR__.'/auth.php';
