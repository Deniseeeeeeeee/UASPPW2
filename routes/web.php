<?php

use Illuminate\Support\Facades\Route;

// Route utama
Route::get('/', [App\Http\Controllers\MainController::class, 'index'])->name('index');

// Route Pekerjaan
Route::prefix('/pekerjaan')->group(function () {
    Route::get('/', [App\Http\Controllers\PekerjaanController::class, 'index'])->name('pekerjaan.index');
    Route::get('/add', [App\Http\Controllers\PekerjaanController::class, 'add'])->name('pekerjaan.add');
    Route::post('insert', [App\Http\Controllers\PekerjaanController::class, 'store'])->name('pekerjaan.store');
    Route::get('edit/{id}', [App\Http\Controllers\PekerjaanController::class, 'edit'])->name('pekerjaan.edit');
    Route::put('update/{id}', [App\Http\Controllers\PekerjaanController::class, 'update'])->name('pekerjaan.update');
    Route::delete('delete/{id}', [App\Http\Controllers\PekerjaanController::class, 'destroy'])->name('pekerjaan.destroy');
});

// Route Pegawai
Route::prefix('/pegawai')->group(function () {
    Route::get('/', [App\Http\Controllers\PegawaiController::class, 'index'])->name('pegawai.index');
    Route::get('/add', [App\Http\Controllers\PegawaiController::class, 'add'])->name('pegawai.add');
    Route::post('/store', [App\Http\Controllers\PegawaiController::class, 'store'])->name('pegawai.store');
    Route::get('/edit/{id}', [App\Http\Controllers\PegawaiController::class, 'edit'])->name('pegawai.edit');
    Route::put('/update/{id}', [App\Http\Controllers\PegawaiController::class, 'update'])->name('pegawai.update');
    Route::delete('/delete/{id}', [App\Http\Controllers\PegawaiController::class, 'destroy'])->name('pegawai.destroy');

});

// Route Captcha 
Route::get('/captcha', function() {
    return captcha_img();
});

Route::get('/test-font', function() {
    $fonts = glob(public_path('assets/fonts').'/*.ttf');
    dd($fonts);
});

Route::get('/test-captcha', function () {
    return view('test-captcha');
});
