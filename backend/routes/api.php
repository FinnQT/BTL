<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\API\AuthController;
use App\Http\Controllers\API\DepartmentController;
use App\Http\Controllers\API\EmployeeController;


Route::get('/', function () {
    return response()->json(['message' => 'Hello world!']);
});

Route::group([
    'prefix' => 'auth'
], function ($router) {
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/login', [AuthController::class, 'login']);

    Route::middleware('jwt')->group(function () {
        Route::get('/profile', [AuthController::class, 'profile']);
        Route::apiResource('/departments', DepartmentController::class);
        Route::apiResource('/employees',   EmployeeController::class);
    });

});