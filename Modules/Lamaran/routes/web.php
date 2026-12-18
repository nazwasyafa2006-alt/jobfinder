<?php

use Illuminate\Support\Facades\Route;
use Modules\Lamaran\Http\Controllers\LamaranController;

Route::middleware(['auth'])->prefix('lamaran')->name('lamaran.')->group(function () {
    Route::get('/', [LamaranController::class, 'index'])->name('index');
    Route::get('/data', [LamaranController::class, 'data'])->name('data');
    Route::post('/', [LamaranController::class, 'store'])->name('store');
    Route::get('/{id}', [LamaranController::class, 'show'])->name('show');
    Route::put('/{id}', [LamaranController::class, 'update'])->name('update');
    Route::delete('/{id}', [LamaranController::class, 'destroy'])->name('destroy');
});