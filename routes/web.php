<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Artisan;
use App\Http\Controllers\MitraController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\KegiatanController;
use App\Http\Controllers\KegiatanMitraController;

Route::get('/storage-link', function () {
    Artisan::call('storage:link');
    return 'Storage link sukses';
});

Route::middleware(['auth', 'verified'])->group(function () {

    // Mitra
    Route::get('/mitra', [MitraController::class, 'index'])->name('mitra.index');
    Route::get('/mitra/create', [MitraController::class, 'create'])->name('mitra.create');
    Route::post('/mitra', [MitraController::class, 'store'])->name('mitra.store');
    // Route::get('/mitra/{mitra}', [MitraController::class, 'show'])->name('mitra.show');
    Route::get('/mitra/{mitra}/edit', [MitraController::class, 'edit'])->name('mitra.edit');
    Route::put('/mitra/{mitra}', [MitraController::class, 'update'])->name('mitra.update');
    Route::delete('/mitra/{mitra}', [MitraController::class, 'destroy'])->name('mitra.destroy');
    Route::post('/mitra/import', [MitraController::class, 'import'])->name('mitra.import');
    Route::get('/mitra/export', [MitraController::class, 'export'])->name('mitra.export');
    // routes/web.php
    Route::delete('/mitra/{mitra}/kegiatan/{kegiatan}', [\App\Http\Controllers\MitraController::class, 'removeKegiatan'])
        ->name('mitra.kegiatan.destroy');

    Route::post('/mitra/{mitra}/kegiatan/create', [\App\Http\Controllers\MitraController::class, 'addKegiatan'])
        ->name('mitra.kegiatan.store');


    Route::prefix('kegiatan/{kegiatan}')->group(function () {
        Route::get('mitra', [KegiatanMitraController::class, 'index'])->name('kegiatan.mitra.index');
        Route::post('mitra', [KegiatanMitraController::class, 'store'])->name('kegiatan.mitra.store');
        Route::delete('mitra/bulk-delete', [KegiatanMitraController::class, 'bulkDelete'])
            ->name('kegiatan.mitra.bulkDelete');

        // cukup pakai ini, tanpa prefix duplikat
        Route::get('mitra/ajax-not-joined', [KegiatanMitraController::class, 'ajaxNotJoined'])->name('kegiatan.mitra.ajaxNotJoined');
        Route::get('mitra/ajax-joined', [KegiatanMitraController::class, 'ajaxJoined'])->name('kegiatan.mitra.ajaxJoined');
    });


    // Route::delete('mitra/{kegiatanMitra}', [KegiatanMitraController::class, 'destroy'])->name('kegiatan.mitra.destroy');
    // Route::delete('mitra', [KegiatanMitraController::class, 'destroyAll'])->name('kegiatan.mitra.destroyAll');





    // Kegiatan
    Route::get('/kegiatan', [KegiatanController::class, 'index'])->name('kegiatan.index');
    Route::get('/kegiatan/create', [KegiatanController::class, 'create'])->name('kegiatan.create');
    Route::post('/kegiatan', [KegiatanController::class, 'store'])->name('kegiatan.store');
    Route::get('/kegiatan/{kegiatan}/edit', [KegiatanController::class, 'edit'])->name('kegiatan.edit');
    Route::put('/kegiatan/{kegiatan}', [KegiatanController::class, 'update'])->name('kegiatan.update');
    Route::delete('/kegiatan/{kegiatan}', [KegiatanController::class, 'destroy'])->name('kegiatan.destroy');
});

Route::get('/', function () {
    return redirect()->route('mitra.index');
});


// Route::get('/dashboard', function () {
//     return view('dashboard');
// })->middleware(['auth', 'verified'])->name('dashboard');


// profil
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';

// // Kegiatan Mitra
    // Route::post('kegiatan/{kegiatan}/mitra', [KegiatanMitraController::class, 'store'])->name('kegiatan.mitra.store');

    // // hapus mitra tertentu dari kegiatan
    // Route::delete('/kegiatan/{kegiatan}/mitra/{mitra}', [KegiatanMitraController::class, 'destroy'])
    //     ->name('kegiatan.mitra.destroy');

    // // hapus semua mitra dari kegiatan
    // Route::delete('/kegiatan/{kegiatan}/mitra', [KegiatanMitraController::class, 'destroyAll'])
    //     ->name('kegiatan.mitra.destroyAll');