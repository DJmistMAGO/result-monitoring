<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ResultController;

Route::get('/', [ResultController::class, 'index'])->name('results.index');
Route::get('/results/fetch', [ResultController::class, 'fetch'])->name('results.fetch');
Route::post('/upload', [ResultController::class, 'upload'])->name('results.upload');
Route::get('/import', [ResultController::class, 'import'])->name('results.import'); 