<?php

// routes/web.php

use App\Http\Controllers\Auth\UserAuthController;
use App\Http\Controllers\Auth\ManagerAuthController;
use App\Http\Controllers\User\DashboardController as UserDashboard;
use App\Http\Controllers\User\ComplaintController as UserComplaint;
use App\Http\Controllers\Manager\DashboardController as ManagerDashboard;
use App\Http\Controllers\Manager\ComplaintController as ManagerComplaint;
use App\Http\Controllers\Manager\ReportController;
use Illuminate\Support\Facades\Route;

// ── Root: redirect to login selection ────────────────────────────────────────
Route::get('/', function () {
    return view('welcome');
})->name('home');

// ════════════════════════════════════════════════════════════════════════════
//  USER AUTHENTICATION
// ════════════════════════════════════════════════════════════════════════════
Route::prefix('user')->name('user.')->group(function () {

    // Guest-only routes
    Route::middleware('guest:web')->group(function () {
        Route::get('/login',     [UserAuthController::class, 'showLoginForm'])->name('login');
        Route::post('/login',    [UserAuthController::class, 'login']);
        Route::get('/register',  [UserAuthController::class, 'showRegisterForm'])->name('register');
        Route::post('/register', [UserAuthController::class, 'register']);
    });

    // Authenticated user routes
    Route::middleware('auth:web')->group(function () {
        Route::post('/logout', [UserAuthController::class, 'logout'])->name('logout');

        // Dashboard
        Route::get('/dashboard', [UserDashboard::class, 'index'])->name('dashboard');

        // Complaints
        Route::prefix('complaints')->name('complaints.')->group(function () {
            Route::get('/',         [UserComplaint::class, 'index'])->name('index');
            Route::get('/create',   [UserComplaint::class, 'create'])->name('create');
            Route::post('/',        [UserComplaint::class, 'store'])->name('store');
            Route::get('/{id}',     [UserComplaint::class, 'show'])->name('show');
            Route::post('/{id}/comment', [UserComplaint::class, 'addComment'])->name('comment');
        });
    });

});

// ════════════════════════════════════════════════════════════════════════════
//  MANAGER / CO-MANAGER AUTHENTICATION
// ════════════════════════════════════════════════════════════════════════════
Route::prefix('manager')->name('manager.')->group(function () {

    // Guest-only
    Route::middleware('guest:manager')->group(function () {
        Route::get('/login',  [ManagerAuthController::class, 'showLoginForm'])->name('login');
        Route::post('/login', [ManagerAuthController::class, 'login']);
    });

    // Authenticated manager routes
    Route::middleware('auth.manager')->group(function () {
        Route::post('/logout', [ManagerAuthController::class, 'logout'])->name('logout');

        // Dashboard
        Route::get('/dashboard', [ManagerDashboard::class, 'index'])->name('dashboard');

        // Complaints
        Route::prefix('complaints')->name('complaints.')->group(function () {
            Route::get('/',                       [ManagerComplaint::class, 'index'])->name('index');
            Route::get('/{id}',                   [ManagerComplaint::class, 'show'])->name('show');
            Route::post('/{id}/update-status',    [ManagerComplaint::class, 'updateStatus'])->name('update-status');
            Route::post('/{id}/assign',           [ManagerComplaint::class, 'assign'])->name('assign');
            Route::post('/{id}/comment',          [ManagerComplaint::class, 'addComment'])->name('comment');
        });

        // Reports & Analytics
        Route::get('/reports', [ReportController::class, 'index'])->name('reports');
    });

});
