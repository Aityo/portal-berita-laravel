<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BeritaController;

/*
|--------------------------------------------------------------------------
| Halaman publik
|--------------------------------------------------------------------------
*/

Route::view('/', 'welcome')
    ->name('home');

/*
|--------------------------------------------------------------------------
| Dashboard umum
|--------------------------------------------------------------------------
*/

Route::view('/dashboard', 'dashboard')
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

/*
|--------------------------------------------------------------------------
| Profile pengguna
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');
});

/*
|--------------------------------------------------------------------------
| Administrator
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:administrator'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::view('/dashboard', 'admin.dashboard')
            ->name('dashboard');

        Route::view('/pengguna', 'admin.pengguna')
            ->name('pengguna');
    });


/*
|--------------------------------------------------------------------------
| Tim Humas
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:humas'])
    ->prefix('humas')
    ->name('humas.')
    ->group(function () {

        Route::view('/dashboard', 'humas.dashboard')
            ->name('dashboard');

        Route::get('/berita', [BeritaController::class, 'index'])
            ->name('berita.index');

        Route::get('/berita/tambah', [BeritaController::class, 'create'])
            ->name('berita.create');

        Route::post('/berita', [BeritaController::class, 'store'])
            ->name('berita.store');
            
            Route::delete('/berita/{berita}', [BeritaController::class, 'destroy'])
    ->name('berita.destroy');
    });
/*
|--------------------------------------------------------------------------
| Pimpinan
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:pimpinan'])
    ->prefix('pimpinan')
    ->name('pimpinan.')
    ->group(function () {
        Route::view('/dashboard', 'pimpinan.dashboard')
            ->name('dashboard');

        Route::view('/review-berita', 'pimpinan.review')
            ->name('review');
    });

/*
|--------------------------------------------------------------------------
| Route authentication bawaan Laravel Breeze
|--------------------------------------------------------------------------
*/

require __DIR__.'/auth.php';