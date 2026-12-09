<?php
use App\Http\Controllers\User\ApplicationController as UserApplicationController;
use App\Http\Controllers\User\JobController as UserJobController;
use App\Http\Controllers\Admin\ApplicationController;
use App\Http\Controllers\Admin\JobController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\CompanyController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\User\DashboardController as UserDashboardController;

// Halaman utama
Route::get('/', function () {
    if (auth()->check()) {
        if (auth()->user()->role === 'admin') {
            return redirect()->route('admin.dashboard');
        }

        return redirect()->route('user.dashboard');
    }

    return redirect()->route('login');
});

// Login dan registrasi hanya untuk pengunjung yang belum login
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.process');

    Route::get('/register', [AuthController::class, 'showRegister'])
        ->name('register');

    Route::post('/register', [AuthController::class, 'register'])
        ->name('register.process');
});

// Logout dan dashboard hanya untuk pengguna yang sudah login
Route::middleware('auth')->group(function () {

    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

    // Halaman khusus Admin
    Route::middleware('role:admin')->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

    Route::resource('categories', CategoryController::class)
    ->except(['create', 'show', 'edit']);

    Route::resource('companies', CompanyController::class)
    ->except(['create', 'show', 'edit']);

    Route::resource('jobs', JobController::class)
    ->except(['create', 'show', 'edit']);

    Route::get('/applications', [ApplicationController::class, 'index'])
    ->name('applications.index');

Route::get('/applications/{application}', [ApplicationController::class, 'show'])
    ->name('applications.show');

Route::patch('/applications/{application}/status', [ApplicationController::class, 'updateStatus'])
    ->name('applications.updateStatus');

Route::get('/applications/{application}/documents/{document}', [ApplicationController::class, 'downloadDocument'])
    ->name('applications.documents.download');
});


    // Halaman khusus User
    Route::middleware('role:user')
    ->prefix('user')
    ->name('user.')
    ->group(function () {
        Route::get('/dashboard', [UserDashboardController::class, 'index'])
            ->name('dashboard');

        Route::get('/jobs', [UserJobController::class, 'index'])
            ->name('jobs.index');

        Route::get('/jobs/{job}', [UserJobController::class, 'show'])
            ->name('jobs.show');

            Route::get('/jobs/{job}/apply', [UserApplicationController::class, 'create'])
    ->name('jobs.apply');

Route::post('/jobs/{job}/apply', [UserApplicationController::class, 'store'])
    ->name('jobs.submit');

    Route::get('/applications', [UserApplicationController::class, 'index'])
    ->name('applications.index');

Route::delete('/applications/{application}', [UserApplicationController::class, 'destroy'])
    ->name('applications.destroy');
    });
});
