<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthenticationController;
use App\Http\Controllers\CompanyController;
use App\Http\Controllers\EmployeeController;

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

Route::group(['middleware' => ['auth:sanctum']],function(){
    Route::apiResource('/companies', CompanyController::class);
    Route::apiResource('/employees', EmployeeController::class);

    Route::post('/auth/logout', [AuthenticationController::class, 'logout']);
    Route::get('/auth/me', [AuthenticationController::class, 'me']);
});

Route::group(['middleware' => ['throttle:auth']],function(){
    Route::post('/auth/register', [AuthenticationController::class, 'register']);
    Route::post('/auth/login', [AuthenticationController::class, 'login']);
});
