<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\JobApplicationController;
use App\Http\Middleware\Authenticate;
use Illuminate\Support\Facades\Route;

Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');

    Route::middleware(Authenticate::class)->group(function () {
        
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
        Route::get('/applications', [JobApplicationController::class, 'applications'])->name('applications');
        Route::get('/download_csv', [JobApplicationController::class, 'download_csv'])->name('download_csv');
        Route::get('/application/{id}', [JobApplicationController::class, 'application'])->name('application.show');
        Route::any('/logout', [AuthController::class, 'logout'])->name('logout');

    });

});
