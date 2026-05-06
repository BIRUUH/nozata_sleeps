<?php

use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\GlobalSoundController as AdminGlobalSoundController;
use App\Http\Controllers\Admin\SystemController as AdminSystemController;
use App\Http\Controllers\Admin\UserReportController as AdminUserReportController;
use App\Http\Controllers\Admin\UserManagementController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Auth\PasswordResetController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\User\AlarmController;
use App\Http\Controllers\User\DashboardController;
use App\Http\Controllers\User\HabitCoachController;
use App\Http\Controllers\User\NotificationController;
use App\Http\Controllers\User\ReportController;
use App\Http\Controllers\User\SleepSessionController;
use App\Http\Controllers\User\SoundscapeController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    if (Auth::check()) {
        return Auth::user()?->isAdmin()
            ? redirect()->route('admin.dashboard')
            : redirect()->route('dashboard');
    }

    return view('welcome');
})->name('landing');

Route::middleware('guest')->group(function (): void {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.submit');

    Route::get('/forgot-password', [PasswordResetController::class, 'showLinkRequestForm'])->name('password.request');
    Route::post('/forgot-password', [PasswordResetController::class, 'sendResetLinkEmail'])->name('password.email');
    Route::get('/reset-password/{token}', [PasswordResetController::class, 'showResetForm'])->name('password.reset');
    Route::post('/reset-password', [PasswordResetController::class, 'reset'])->name('password.update');

    Route::post('/lapor-admin/inactive', [ReportController::class, 'storeFromLogin'])->name('reports.guest.store');
});

Route::middleware(['auth', 'active'])->group(function (): void {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');

    Route::middleware('role:user')->group(function (): void {
        Route::get('/dashboard', DashboardController::class)->name('dashboard');

        Route::get('/sleep-sessions', [SleepSessionController::class, 'index'])->name('sleep-sessions.index');
        Route::post('/sleep-sessions/start', [SleepSessionController::class, 'start'])->name('sleep-sessions.start');
        Route::post('/sleep-sessions/stop', [SleepSessionController::class, 'stopActive'])->name('sleep-sessions.stop');
        Route::post('/sleep-sessions/manual', [SleepSessionController::class, 'storeManual'])->name('sleep-sessions.manual.store');

        Route::get('/soundscape', [SoundscapeController::class, 'index'])->name('soundscape.index');
        Route::post('/soundscape/favorites/{sound}', [SoundscapeController::class, 'toggleFavorite'])->name('soundscape.favorites.toggle');
        Route::post('/soundscape/presets', [SoundscapeController::class, 'storePreset'])->name('soundscape.presets.store');
        Route::put('/soundscape/presets/{preset}', [SoundscapeController::class, 'updatePreset'])->name('soundscape.presets.update');
        Route::delete('/soundscape/presets/{preset}', [SoundscapeController::class, 'deletePreset'])->name('soundscape.presets.destroy');
        Route::patch('/soundscape/presets/{preset}/default', [SoundscapeController::class, 'setDefaultPreset'])->name('soundscape.presets.default');
        Route::get('/soundscape/stream/{sound}', [SoundscapeController::class, 'stream'])->name('soundscape.stream');

        Route::get('/alarms', [AlarmController::class, 'index'])->name('alarms.index');
        Route::post('/alarms', [AlarmController::class, 'store'])->name('alarms.store');
        Route::put('/alarms/{alarm}', [AlarmController::class, 'update'])->name('alarms.update');
        Route::delete('/alarms/{alarm}', [AlarmController::class, 'destroy'])->name('alarms.destroy');

        Route::get('/coach', HabitCoachController::class)->name('coach.index');

        Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
        Route::patch('/notifications/{notification}/read', [NotificationController::class, 'markAsRead'])->name('notifications.read');

        Route::get('/lapor', [ReportController::class, 'index'])->name('reports.index');
        Route::post('/lapor', [ReportController::class, 'store'])->name('reports.store');
    });

    Route::prefix('/admin')->name('admin.')->middleware('role:admin')->group(function (): void {
        Route::get('/dashboard', AdminDashboardController::class)->name('dashboard');

        Route::get('/users', [UserManagementController::class, 'index'])->name('users.index');
        Route::get('/users/{user}', [UserManagementController::class, 'show'])->name('users.show');
        Route::patch('/users/{user}/toggle-active', [UserManagementController::class, 'toggleActive'])->name('users.toggle-active');
        Route::patch('/users/{user}/role', [UserManagementController::class, 'updateRole'])->name('users.role');
        Route::patch('/users/{user}/reset-password', [UserManagementController::class, 'resetPassword'])->name('users.reset-password');

        Route::get('/sounds', [AdminGlobalSoundController::class, 'index'])->name('sounds.index');
        Route::get('/sounds/create', [AdminGlobalSoundController::class, 'create'])->name('sounds.create');
        Route::post('/sounds', [AdminGlobalSoundController::class, 'store'])->name('sounds.store');
        Route::get('/sounds/{sound}/stream', [AdminGlobalSoundController::class, 'stream'])->name('sounds.stream');
        Route::get('/sounds/{sound}/edit', [AdminGlobalSoundController::class, 'edit'])->name('sounds.edit');
        Route::put('/sounds/{sound}', [AdminGlobalSoundController::class, 'update'])->name('sounds.update');
        Route::delete('/sounds/{sound}', [AdminGlobalSoundController::class, 'destroy'])->name('sounds.destroy');

        Route::get('/system', [AdminSystemController::class, 'index'])->name('system.index');
        Route::post('/system/backup', [AdminSystemController::class, 'backup'])->name('system.backup');
        Route::post('/system/restore', [AdminSystemController::class, 'restore'])->name('system.restore');

        Route::get('/messages', [AdminUserReportController::class, 'index'])->name('messages.index');
        Route::get('/messages/{report}', [AdminUserReportController::class, 'show'])->name('messages.show');
        Route::patch('/messages/{report}/status', [AdminUserReportController::class, 'updateStatus'])->name('messages.status');
        Route::delete('/messages/{report}', [AdminUserReportController::class, 'destroy'])->name('messages.destroy');
    });
});
