<?php

use App\Http\Controllers\IncomesController;
use App\Http\Controllers\OrdersController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SalesController;
use App\Http\Controllers\StockController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');
Route::get('/sales', [SalesController::class, 'index']);
Route::get('/orders', [OrdersController::class, 'index']);
Route::get('/stocks', [StockController::class, 'index']);
Route::get('/incomes', [IncomesController::class, 'index']);