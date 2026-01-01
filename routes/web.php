<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\UserController;

/*
|--------------------------------------------------------------------------
| PUBLIC ROUTES
|--------------------------------------------------------------------------
*/

Route::get('/', fn () => redirect('/login'));

Route::get('/login', fn () => view('auth.login'))
    ->name('login');

Route::post('/login', function (Request $request) {
    $credentials = $request->validate([
        'email'    => ['required', 'email'],
        'password' => ['required'],
    ]);

    if (Auth::attempt($credentials)) {
        $request->session()->regenerate();

        return match (auth()->user()->role) {
            'super_admin' => redirect('/super-admin'),
            'admin'       => redirect('/admin'),
            default       => redirect('/user'),
        };
    }

    return back()->withErrors([
        'email' => 'Email atau password salah.',
    ]);
});

Route::post('/logout', function (Request $request) {
    Auth::logout();

    $request->session()->invalidate();
    $request->session()->regenerateToken();

    return redirect('/login');
})->name('logout');

/*
|--------------------------------------------------------------------------
| PROTECTED ROUTES (AUTH)
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    // Dashboard umum (opsional, bisa jadi halaman default redirect per role)
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    // Dashboard spesifik role
    Route::middleware('role:super_admin')->get('/super-admin', fn () =>
        view('dashboard.super_admin')
    )->name('super_admin.dashboard');

    Route::middleware('role:admin')->get('/admin', fn () =>
        view('dashboard.admin')
    )->name('admin.dashboard');

    Route::middleware('role:user')->get('/user', fn () =>
        view('dashboard.user')
    )->name('user.dashboard');

    /*
    |--------------------------------------------------------------------------
    | USER MANAGEMENT (Super Admin & Admin)
    |--------------------------------------------------------------------------
    | Hanya role super_admin dan admin yang bisa akses
    */
    Route::middleware('role:super_admin,admin')->group(function () {

        Route::get('/users', [UserController::class, 'index'])
            ->name('users.index');

        Route::get('/users/create', [UserController::class, 'create'])
            ->name('users.create');

        Route::post('/users', [UserController::class, 'store'])
            ->name('users.store');

        Route::patch('/users/{user}/toggle', [UserController::class, 'toggle'])
            ->name('users.toggle');
    });

});
