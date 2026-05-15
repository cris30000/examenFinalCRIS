<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\ArmycorpController;
use App\Http\Controllers\Api\QuarterController;
use App\Http\Controllers\Api\CompanyController;
use App\Http\Controllers\Api\ServiceController;
use App\Http\Controllers\Api\SoldierController;
use App\Http\Controllers\Api\SoldierserviceController;





/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::apiResource('armycorps', ArmycorpController::class);
Route::apiResource('quarters', QuarterController::class);
Route::apiResource('companies', CompanyController::class);
Route::apiResource('services', ServiceController::class);
Route::apiResource('soldier', SoldierController::class);
Route::apiResource('soldierservices', SoldierserviceController::class);

