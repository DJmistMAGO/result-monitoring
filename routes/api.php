<?php


use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ResultApiController;

// routes/api.php
Route::get('results/datatables', [ResultApiController::class, 'datatable']);