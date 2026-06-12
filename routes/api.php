<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\PostController;
use Illuminate\Support\Facades\Route;

Route::post('/signup', [AuthController::class, 'signup']);
Route::post('/login', [AuthController::class, 'login']);
Route::middleware('auth:sanctum')->post('/changepassword', [AuthController::class, 'changepassword']);
Route::middleware('auth:sanctum')->post('/logout', [AuthController::class, 'logout']);
Route::middleware('auth:sanctum')->post('/createpost', [PostController::class, 'createpost']);
Route::middleware('auth:sanctum')->post('/updatepost/{id}', [PostController::class, 'updatepost']);
Route::middleware('auth:sanctum')->get('/getallpost', [PostController::class, 'getallpost']);
Route::middleware('auth:sanctum')->get('/getsinlepost/{id}', [PostController::class, 'getsinlepost']);
Route::middleware('auth:sanctum')->post('/deletepost/{id}', [PostController::class, 'deletepost']);
Route::middleware('auth:sanctum')->get('/getmypost', [PostController::class, 'getmypost']);
Route::middleware('auth:sanctum')->get('/getalluser', [AuthController::class, 'getalluser']);
