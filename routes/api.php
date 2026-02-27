<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::apiResource('users', App\Http\Controllers\Api\UserController::class);
Route::apiResource('items', App\Http\Controllers\Api\ItemController::class);
Route::apiResource('transactions', App\Http\Controllers\Api\TransactionController::class);

Route::get('metrics/transactions', [App\Http\Controllers\Api\AnalyticsController::class, 'transactionMetrics']);
Route::get('metrics/items/trending', [App\Http\Controllers\Api\AnalyticsController::class, 'trendingItems']);
Route::get('metrics/users/{user}/activity', [App\Http\Controllers\Api\AnalyticsController::class, 'userActivity']);

Route::get('relations/buyer/{buyer}/sellers', [App\Http\Controllers\Api\AnalyticsController::class, 'buyerSellers']);
Route::get('relations/seller/{seller}/buyers', [App\Http\Controllers\Api\AnalyticsController::class, 'sellerBuyers']);
Route::get('relations/item/{item}/participants', [App\Http\Controllers\Api\AnalyticsController::class, 'itemParticipants']);
Route::get('metrics/users', [App\Http\Controllers\Api\AnalyticsController::class, 'users']);
