<?php

use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use Laravel\Fortify\Http\Controllers\AuthenticatedSessionController;
use Laravel\Fortify\Http\Controllers\PasswordResetLinkController;
use Laravel\Fortify\Http\Controllers\NewPasswordController;

/*
|--------------------------------------------------------------------------
| Auth Routes (Fortify custom)
|--------------------------------------------------------------------------
*/
Route::middleware(['guest:'.config('fortify.guard')])->group(function () {
    Route::get('/adminpage', [AuthenticatedSessionController::class, 'create'])->name('login');

    $limiter = config('fortify.limiters.login');
    Route::post('/adminpage', [AuthenticatedSessionController::class, 'store'])
        ->middleware(array_filter([$limiter ? 'throttle:'.$limiter : null]));

    Route::get('/lupa-password', [PasswordResetLinkController::class, 'create'])->name('password.request');
    Route::post('/lupa-password', [PasswordResetLinkController::class, 'store'])->name('password.email');

    Route::get('/reset-password/{token}', [NewPasswordController::class, 'create'])->name('password.reset');
    Route::post('/reset-password', [NewPasswordController::class, 'store'])->name('password.update');
});

Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');

Route::get('/logout', function () {
    auth()->logout();
    request()->session()->invalidate();
    request()->session()->regenerateToken();
    return redirect()->route('login');
})->name('logout.get');

/*
|--------------------------------------------------------------------------
| Admin Backend Routes
|--------------------------------------------------------------------------
*/
Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->prefix('backend')->as('admin.')->namespace('App\Http\Controllers\Admin')->group(function () {

    // Dashboard
    Route::get('/dashboard', [\App\Http\Controllers\Admin\DashboardController::class, 'index'])
        ->name('dashboard.index');

    // Profile
    Route::get('/user/profile', [\App\Http\Controllers\Admin\UserProfile\ProfileController::class, 'show'])
        ->name('user.profile');
    Route::put('/user/profile', [\App\Http\Controllers\Admin\UserProfile\ProfileController::class, 'update'])
        ->name('user.profile.update');

    // Password
    Route::get('/user/password', [\App\Http\Controllers\Admin\UserProfile\PasswordController::class, 'show'])
        ->name('user.password');
    Route::put('/user/password', [\App\Http\Controllers\Admin\UserProfile\PasswordController::class, 'update'])
        ->name('user.password.update');

    // Data Master: Role
    Route::middleware('has_access:module.data-master.role.index')->group(function () {
        Route::get('/data-master/role', [\App\Http\Controllers\Admin\DataMaster\RoleController::class, 'index'])
            ->name('data-master.role.index');
        Route::get('/data-master/role/table', [\App\Http\Controllers\Admin\DataMaster\RoleController::class, 'table'])
            ->name('data-master.role.table');
    });
    Route::middleware('has_access:module.data-master.role.create')->group(function () {
        Route::get('/data-master/role/create', [\App\Http\Controllers\Admin\DataMaster\RoleController::class, 'create'])
            ->name('data-master.role.create');
        Route::post('/data-master/role', [\App\Http\Controllers\Admin\DataMaster\RoleController::class, 'store'])
            ->name('data-master.role.store');
    });
    Route::middleware('has_access:module.data-master.role.edit')->group(function () {
        Route::get('/data-master/role/{role}/edit', [\App\Http\Controllers\Admin\DataMaster\RoleController::class, 'edit'])
            ->name('data-master.role.edit');
        Route::put('/data-master/role/{role}', [\App\Http\Controllers\Admin\DataMaster\RoleController::class, 'update'])
            ->name('data-master.role.update');
    });
    Route::middleware('has_access:module.data-master.role.delete')->group(function () {
        Route::delete('/data-master/role/{role}', [\App\Http\Controllers\Admin\DataMaster\RoleController::class, 'destroy'])
            ->name('data-master.role.delete');
    });

    // Data Master: User
    Route::middleware('has_access:module.data-master.user.index')->group(function () {
        Route::get('/data-master/user', [\App\Http\Controllers\Admin\DataMaster\UserController::class, 'index'])
            ->name('data-master.user.index');
        Route::get('/data-master/user/table', [\App\Http\Controllers\Admin\DataMaster\UserController::class, 'table'])
            ->name('data-master.user.table');
    });
    Route::middleware('has_access:module.data-master.user.create')->group(function () {
        Route::get('/data-master/user/create', [\App\Http\Controllers\Admin\DataMaster\UserController::class, 'create'])
            ->name('data-master.user.create');
        Route::post('/data-master/user', [\App\Http\Controllers\Admin\DataMaster\UserController::class, 'store'])
            ->name('data-master.user.store');
    });
    Route::middleware('has_access:module.data-master.user.edit')->group(function () {
        Route::get('/data-master/user/{user}/edit', [\App\Http\Controllers\Admin\DataMaster\UserController::class, 'edit'])
            ->name('data-master.user.edit');
        Route::put('/data-master/user/{user}', [\App\Http\Controllers\Admin\DataMaster\UserController::class, 'update'])
            ->name('data-master.user.update');
    });
    Route::middleware('has_access:module.data-master.user.delete')->group(function () {
        Route::delete('/data-master/user/{user}', [\App\Http\Controllers\Admin\DataMaster\UserController::class, 'destroy'])
            ->name('data-master.user.delete');
    });
});
