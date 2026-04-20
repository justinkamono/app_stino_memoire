<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AITestController;

Route::get('/ai-test', [AITestController::class, 'checkConnection']);
Route::get('/ai-test', [AITestController::class, 'checkConnection']);
