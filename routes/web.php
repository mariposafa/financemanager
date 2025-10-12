<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\SuperAdminController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn() => redirect('/login'));

Route::get('/login', [AuthController::class, 'login'])->name('login');
Route::get('/auth/google', [AuthController::class, 'redirectToGoogle'])->name('google.redirect');
Route::get('/auth/google/callback', [AuthController::class, 'handleGoogleCallback']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
Route::get('/logout', function () {
    return view('auth.logout'); // Corrected to auth.logout based on your file structure
})->middleware('auth')->name('logout.confirm'); // It's good practice to name this route too

// Role request routes
Route::post('/request-role', [AuthController::class, 'requestRole'])->name('request.role');

// SuperAdmin routes
Route::middleware(['auth', 'role:superadmin'])->prefix('superadmin')->name('superadmin.')->group(function () {
    Route::get('/dashboard', [SuperAdminController::class, 'dashboard'])->name('dashboard');
    Route::post('/promote-admin', [SuperAdminController::class, 'promoteAdmin'])->name('promote.admin');
    Route::post('/promote-user', [SuperAdminController::class, 'promoteUser'])->name('promote.user');
    Route::post('/demote-admin/{user}', [SuperAdminController::class, 'demoteAdmin'])->name('demote.admin');
    Route::post('/role-request/{request}/approve', [SuperAdminController::class, 'approveRequest'])->name('approve.request');
    Route::post('/role-request/{request}/deny', [SuperAdminController::class, 'denyRequest'])->name('deny.request');
    Route::get('/admins', [SuperAdminController::class, 'admins'])->name('admins');
    Route::delete('/admins/{user}', [SuperAdminController::class, 'deleteAdmin'])->name('delete.admin');
    Route::get('/activity-logs', [SuperAdminController::class, 'activityLogs'])->name('activity.logs');
});

// Admin routes
Route::middleware(['auth', 'role:admin,superadmin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::post('/promote-user', [AdminController::class, 'promoteUser'])->name('promote.user');
    Route::post('/role-request/{request}/approve', [AdminController::class, 'approveRequest'])->name('approve.request');
    Route::post('/role-request/{request}/deny', [AdminController::class, 'denyRequest'])->name('deny.request');
    Route::get('/users', [AdminController::class, 'users'])->name('users');
    Route::delete('/users/{user}', [AdminController::class, 'deleteUser'])->name('delete.user');
    Route::get('/transactions', [AdminController::class, 'transactions'])->name('transactions');
    Route::get('/activity-logs', [AdminController::class, 'activityLogs'])->name('activity.logs');
    Route::get('/analytics', [AdminController::class, 'analytics'])->name('analytics');
});

// User routes
Route::middleware(['auth', 'role:user'])->prefix('user')->name('user.')->group(function () {
    Route::get('/dashboard', [UserController::class, 'dashboard'])->name('dashboard');
    Route::get('/transactions', [UserController::class, 'transactions'])->name('transactions');
    Route::post('/transactions', [UserController::class, 'storeTransaction'])->name('transactions.store');
    Route::put('/transactions/{transaction}', [UserController::class, 'updateTransaction'])->name('transactions.update');
    Route::delete('/transactions/{transaction}', [UserController::class, 'deleteTransaction'])->name('transactions.delete');
    Route::get('/export', [UserController::class, 'exportTransactions'])->name('export');
    Route::get('/analytics', [UserController::class, 'analytics'])->name('analytics');
});