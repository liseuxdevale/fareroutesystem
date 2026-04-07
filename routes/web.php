<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\User;
use App\Http\Controllers\Admin;
use App\Http\Controllers\Moderator;

// Landing Page
Route::get('/', fn() => view('landing'))->name('landing');

// Auth Routes
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// User Routes
Route::middleware(['auth', 'role:user'])->prefix('user')->name('user.')->group(function () {
    Route::get('/dashboard', [User\DashboardController::class, 'index'])->name('dashboard');
    Route::get('/find-route', [User\RouteController::class, 'find'])->name('routes.find');
    Route::get('/route-results', [User\RouteController::class, 'search'])->name('routes.search');
    Route::get('/route-map', [User\RouteController::class, 'map'])->name('routes.map');
    Route::get('/fares', [User\FareController::class, 'index'])->name('fares.index');
    Route::get('/fares/{id}', [User\FareController::class, 'show'])->name('fares.show');
    Route::get('/report', [User\ReportController::class, 'create'])->name('report.create');
    Route::post('/report', [User\ReportController::class, 'store'])->name('report.store');
});

// Admin Routes
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [Admin\DashboardController::class, 'index'])->name('dashboard');
    Route::get('/routes', [Admin\RouteController::class, 'index'])->name('routes.index');
    Route::post('/routes', [Admin\RouteController::class, 'store'])->name('routes.store');
    Route::put('/routes/{route}', [Admin\RouteController::class, 'update'])->name('routes.update');
    Route::delete('/routes/{route}', [Admin\RouteController::class, 'destroy'])->name('routes.destroy');
    Route::get('/fares', [Admin\FareController::class, 'index'])->name('fares.index');
    Route::put('/fares/{route}', [Admin\FareController::class, 'update'])->name('fares.update');
    Route::get('/reports', [Admin\ReportController::class, 'index'])->name('reports.index');
    Route::put('/reports/{report}/resolve', [Admin\ReportController::class, 'resolve'])->name('reports.resolve');
    Route::put('/reports/{report}/reopen', [Admin\ReportController::class, 'reopen'])->name('reports.reopen');
    Route::get('/logs', [Admin\SystemLogController::class, 'index'])->name('logs.index');
    Route::get('/analytics', [Admin\AnalyticsController::class, 'index'])->name('analytics.index');
});

// Moderator Routes
Route::middleware(['auth', 'role:moderator'])->prefix('moderator')->name('moderator.')->group(function () {
    Route::get('/dashboard', [Moderator\DashboardController::class, 'index'])->name('dashboard');
    Route::get('/reports', [Moderator\ReportController::class, 'index'])->name('reports.index');
    Route::put('/reports/{report}/approve', [Moderator\ReportController::class, 'approve'])->name('reports.approve');
    Route::put('/reports/{report}/flag', [Moderator\ReportController::class, 'flag'])->name('reports.flag');
    Route::get('/fares', [Moderator\FareController::class, 'index'])->name('fares.index');
    Route::put('/fares/{route}', [Moderator\FareController::class, 'update'])->name('fares.update');
});
