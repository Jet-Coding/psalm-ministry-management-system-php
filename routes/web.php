<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\EvangelismController;
use App\Http\Controllers\Admin\DiscipleshipController;
use App\Http\Controllers\Admin\CclSessionController;
use App\Http\Controllers\Admin\CclLeaderController;
use App\Http\Controllers\Admin\LeadController;
use App\Http\Controllers\Admin\TaskController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\TargetController;
use App\Http\Controllers\Admin\DistrictController;
use App\Http\Controllers\Admin\SettingsController;

Route::get('/', function () {
    return view('welcome');
});

// Authenticated and verified routes
Route::middleware(['auth', 'verified'])->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    // User profile - keep the standard Laravel profile routes
    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');

    // Admin and Manager access
    Route::middleware('role:admin|manager')->group(function () {

        // Password management
        Route::put('/profile/password', [AdminController::class, 'updatePassword'])
            ->name('profile.password');

        // Evangelism
        Route::resource('admin/evangelism', EvangelismController::class)
            ->names('admin.evangelism');

        // Discipleship
        Route::resource('admin/discipleship', DiscipleshipController::class)
            ->names('admin.discipleship');

        // CCL Leader Weekly Monitoring
        Route::get(
            'admin/ccl-leaders/weekly-monitoring',
            [CclLeaderController::class, 'weeklyMonitoring']
        )->name('admin.ccl-leaders.weekly-monitoring');

        // CCL Leaders
        Route::resource('admin/ccl-leaders', CclLeaderController::class)
            ->names('admin.ccl-leaders');

        Route::get('admin/discipleship/{discipleship}/ccl-sessions',
            [CclSessionController::class, 'index']
        )->name('admin.discipleship.ccl-sessions.index');

        Route::get('admin/discipleship/{discipleship}/ccl-sessions/create',
            [CclSessionController::class, 'create']
        )->name('admin.discipleship.ccl-sessions.create');

        Route::post('admin/discipleship/{discipleship}/ccl-sessions',
            [CclSessionController::class, 'store']
        )->name('admin.discipleship.ccl-sessions.store');

        Route::post(
            'admin/discipleship/{discipleship}/ccl-sessions/{session}/approve',
            [CclSessionController::class, 'approve']
        )->name('admin.discipleship.ccl-sessions.approve');

        Route::post(
            'admin/discipleship/{discipleship}/ccl-sessions/{session}/reject',
            [CclSessionController::class, 'reject']
        )->name('admin.discipleship.ccl-sessions.reject');

        Route::get(
            'admin/discipleship/{discipleship}/ccl-sessions/{session}/edit',
            [CclSessionController::class, 'edit']
        )->name('admin.discipleship.ccl-sessions.edit');

        Route::put(
            'admin/discipleship/{discipleship}/ccl-sessions/{session}',
            [CclSessionController::class, 'update']
        )->name('admin.discipleship.ccl-sessions.update');

        Route::delete(
            'admin/discipleship/{discipleship}/ccl-sessions/{session}',
            [CclSessionController::class, 'destroy']
        )->name('admin.discipleship.ccl-sessions.destroy');

        // Leads
        Route::resource('admin/leads', LeadController::class)
            ->names('admin.leads');

        // Monthly Targets
        Route::get('/admin/targets', [TargetController::class, 'index'])
            ->name('admin.targets.index');

        Route::post('/admin/targets', [TargetController::class, 'store'])
            ->name('admin.targets.store');

        Route::put('/admin/targets/annual', [TargetController::class, 'updateAnnual'])
            ->name('admin.targets.annual');
        
        Route::resource('admin/districts', DistrictController::class)
            ->names('admin.districts');

        Route::get('/admin/settings', [SettingsController::class, 'index'])
            ->name('admin.settings.index');

        Route::put('/admin/settings', [SettingsController::class, 'update'])
            ->name('admin.settings.update');
    });

    // Admin, Manager, and Sales access
    Route::middleware('role:admin|manager|sales')->group(function () {

        // Tasks
        Route::resource('admin/tasks', TaskController::class)
            ->names('admin.tasks');
    });
});

require __DIR__.'/auth.php';
