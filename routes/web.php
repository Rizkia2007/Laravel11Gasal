
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\MahasiswaController;
use App\Http\Middleware\LogAksesMahasiswa;

// HALAMAN UTAMA
Route::get('/', function () {
    return redirect('/login');
});

// ROUTE AUTENTIKASI
Route::middleware('guest')->group(function () {

    Route::get('/login', [AuthController::class, 'showLoginForm'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login']);

    Route::get('/register', [AuthController::class, 'showRegistrationForm']);

    Route::post('/register', [AuthController::class, 'register']);
});

// LOGOUT
Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// ROUTE MAHASISWA
Route::middleware(['auth', LogAksesMahasiswa::class])->group(function () {

    // KAPRODI DAN MAHASISWA DAPAT MELIHAT DATA
    Route::middleware('role:kaprodi,mahasiswa')->group(function () {

        Route::get('/mahasiswa', [MahasiswaController::class, 'index'])
            ->name('mahasiswa.index');

        Route::get('/mahasiswa/download/{mahasiswa}', [MahasiswaController::class, 'download'])
            ->name('mahasiswa.download');

        Route::get('/mahasiswa/{mahasiswa}', [MahasiswaController::class, 'show'])
            ->name('mahasiswa.show');
    });

    // KHUSUS KAPRODI DAPAT MENGELOLA DATA
    Route::middleware('role:kaprodi')->group(function () {

        Route::get('/mahasiswa/create', [MahasiswaController::class, 'create'])
            ->name('mahasiswa.create');

        Route::post('/mahasiswa', [MahasiswaController::class, 'store'])
            ->name('mahasiswa.store');

        Route::get('/mahasiswa/{mahasiswa}/edit', [MahasiswaController::class, 'edit'])
            ->name('mahasiswa.edit');

        Route::put('/mahasiswa/{mahasiswa}', [MahasiswaController::class, 'update'])
            ->name('mahasiswa.update');

        Route::delete('/mahasiswa/{mahasiswa}', [MahasiswaController::class, 'destroy'])
            ->name('mahasiswa.destroy');
    });
});
