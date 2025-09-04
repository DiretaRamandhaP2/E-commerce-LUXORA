<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\UserController;


Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::prefix('user')->group(function (){
    Route::get('/show',[UserController::class,'show']);
    Route::post('/create',[UserController::class,'create']);
    Route::post('/{id}/edit',[UserController::class,'edit']);
});
