<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\BuildingController;
use App\Http\Controllers\Api\BlockController;
use App\Http\Controllers\Api\CustomerController;
use App\Http\Controllers\Api\EmployeeDetailController;
use App\Http\Controllers\Api\ExpenseController;
use App\Http\Controllers\Api\PaymentController;

Route::get('/', function () {
    return response()->json([
        'success' => true,
        'message' => 'Welcome to the Building Management API',
        'version' => 'v1.0',
    ]);
});

// ✅ Building routes
Route::apiResource('buildings', BuildingController::class);

// ✅ Block routes
Route::apiResource('blocks', BlockController::class);

// ✅ Customer routes
Route::apiResource('customers', CustomerController::class);

// ✅ Employee Detail routes (no index)
Route::apiResource('employee-details', EmployeeDetailController::class)
    ->except(['index']);

// ✅ Expense routes
Route::apiResource('expenses', ExpenseController::class);

// ✅ Payment routes
Route::apiResource('payments', PaymentController::class);

// ✅ (Optional) Authenticated user example (if you use Sanctum later)
Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});


Route::middleware(['auth:sanctum'])->get('/user', function (Request $request) {
    return $request->user();
});
