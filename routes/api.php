<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AITestController;
use App\Http\Controllers\MovementController;

Route::get('/ai-test', [AITestController::class, 'checkConnection']);
Route::get('/movements/chart-data', [MovementController::class, 'getChartData']);

Route::get('/ai/predict/{article_code}', [AITestController::class, 'getPrediction']);