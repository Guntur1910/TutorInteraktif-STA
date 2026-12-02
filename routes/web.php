<?php

use App\Http\Controllers\DocumentController;
use App\Http\Controllers\DosenAuthController;
use App\Http\Controllers\MaterialController;
use App\Http\Controllers\TutorController;
use App\Http\Middleware\EnsureDosen;
use Illuminate\Support\Facades\Route;

// Halaman pilihan peran (Mahasiswa / Dosen)
Route::get('/', function () {
    return view('masuk');
})->name('masuk');

// Halaman mahasiswa
Route::get('/tutor', [TutorController::class, 'index']);
Route::post('/tutor/ask', [TutorController::class, 'ask']);

// Halaman dosen (hanya akun dengan role "dosen")
Route::prefix('dosen')->name('dosen.')->group(function () {
    Route::get('login', [DosenAuthController::class, 'showLogin'])->name('login');
    Route::post('login', [DosenAuthController::class, 'login'])->middleware('throttle:5,1');

    Route::middleware(EnsureDosen::class)->group(function () {
        Route::redirect('/', '/dosen/dokumen');
        Route::post('logout', [DosenAuthController::class, 'logout'])->name('logout');
        Route::resource('dokumen', DocumentController::class)
            ->only(['index', 'store', 'destroy'])
            ->parameters(['dokumen' => 'document'])
            ->names('documents');
        Route::resource('materi', MaterialController::class)
            ->except('show')
            ->parameters(['materi' => 'material'])
            ->names('materials');
    });
});