<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\SuperAdminController;
use App\Http\Controllers\StockController;
use App\Http\Controllers\AgentController;
use App\Http\Controllers\OrderApprovedController;
use App\Http\Controllers\UserManagementController;

// 🔹 Login routes
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);

// 🔹 Agent routes
Route::middleware('auth')->group(function () {
    Route::get('agent/dashboard', [AgentController::class, 'dashboard'])->name('agent.dashboard');
    Route::get('agent/profile', [AgentController::class, 'profile'])->name('agent.profile');
    Route::put('agent/profile', [AgentController::class, 'updateProfile'])->name('agent.profile.update');
});

// 🔹 SuperAdmin routes
Route::prefix('superadmin')->middleware('auth')->group(function () {
    Route::get('/dashboard', [SuperAdminController::class, 'dashboard'])->name('superadmin.dashboard');

    // Orders
    Route::get('/showorder', [SuperAdminController::class, 'showOrder'])->name('superadmin.showorder');
    Route::post('/approve-order/{id}', [SuperAdminController::class, 'approveOrder'])->name('superadmin.approveOrder');
    Route::post('/cancel-order/{id}', [SuperAdminController::class, 'cancelOrder'])->name('superadmin.cancelOrder');
    Route::get('/orderdetail', [SuperAdminController::class, 'showApprovedCancelledOrders'])->name('superadmin.orderdetail');

    // User Management
    Route::get('/usermanagement', [UserManagementController::class, 'index'])->name('superadmin.usermanagement');
    Route::post('/usermanagement/add', [UserManagementController::class, 'store'])->name('superadmin.usermanagement.add');
    Route::post('/usermanagement/update/{id}', [UserManagementController::class, 'update'])->name('superadmin.usermanagement.update');
    Route::get('/usermanagement/delete/{id}', [UserManagementController::class, 'destroy'])->name('superadmin.usermanagement.delete');

     Route::put('/users/{id}', [SuperAdminController::class, 'updateUser'])->name('superadmin.users.update');
});

// 🔹 Public stock form
Route::get('/stock', [StockController::class, 'index'])->name('stock');
Route::post('/stock', [StockController::class, 'store'])->name('stock.store');

// 🔹 Public order list (if needed)
Route::get('/showorder', [OrderApprovedController::class, 'showOrder'])->name('showorder');

Route::post('/logout', function () {
    Auth::logout();
    return redirect('/login'); // redirect to login page after logout
})->name('logout');
Route::get('/agent/register', [AgentController::class, 'showRegisterForm'])->name('agent.register.form');
Route::post('/agent/register', [AgentController::class, 'registration'])->name('agent.register'); // POST

Route::get('/agent/login', [AgentController::class, 'showLoginForm'])->name('agent.login');

// Agent protected routes (must be logged in)
Route::middleware('auth')->group(function () {
    Route::get('agent/dashboard', [AgentController::class, 'dashboard'])->name('agent.dashboard');
    Route::get('agent/profile', [AgentController::class, 'profile'])->name('agent.profile');
    Route::put('agent/profile', [AgentController::class, 'updateProfile'])->name('agent.profile.update');
    Route::post('/agent/logout', [AgentController::class, 'logout'])->name('agent.logout');
});