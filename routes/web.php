<?php

use App\Http\Controllers\ArsipController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    
    Route::get('/arsips', [ArsipController::class, "index"])->name('arsip.index');

    Route::get('/arsips/create', [ArsipController::class, 'create'])->name('arsips.create');
    Route::post('/arsips', [ArsipController::class, 'store'])->name('arsips.store');

    Route::delete(('/arsips/{arsip}'), [ArsipController::class, 'destroy'])->name('arsips.destroy');

    Route::get('/arsips/{arsip}/edit', [ArsipController::class, 'edit'])->name('arsips.edit');
    Route::put('/arsips/{arsip}', [ArsipController::class, 'update'])->name('arsips.update');

});




require __DIR__.'/auth.php';
