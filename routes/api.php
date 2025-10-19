<?php

use App\Http\Controllers\AuthCotroller;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\EventController;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');
Route::post('register',[AuthCotroller::class,'register']);
Route::post('login',[AuthCotroller::class,'login']);
Route::middleware('auth:sanctum')->group(function(){

    Route::post('users',[AuthCotroller::class,'user'])->middleware('is_admin');  
    Route::post('logout',[AuthCotroller::class,'logout']);
});

Route::get('categoris',[CategoryController::class,'index']);
Route::get('categoris/{id}',[CategoryController::class,'show']);
Route::post('categoris_store',[CategoryController::class,'store'])->middleware('auth:sanctum','is_admin');
Route::put('categoris/{category}',[CategoryController::class,'update'])->middleware('auth:sanctum','is_admin');
Route::delete('categoris/{category}',[CategoryController::class,'deleted'])->middleware('auth:sanctum','is_admin');
Route::patch('categoris/{category}/toggle',[CategoryController::class,'toggle'])->middleware('auth:sanctum','is_admin');

Route::get('events',[EventController::class,'index'])->middleware('auth:sanctum','is_admin');
Route::get('events/{id}',[EventController::class,'show']);
Route::post('events_store',[EventController::class,'store'])->middleware('auth:sanctum','is_admin');
Route::put('events/{Event}',[EventController::class,'update'])->middleware('auth:sanctum','is_admin');
Route::delete('events/{Event}',[EventController::class,'deleted'])->middleware('auth:sanctum','is_admin');
Route::patch('events/{Event}/toggle',[EventController::class,'toggle'])->middleware('auth:sanctum','is_admin');

Route::get('booking',[BookingController::class,'index'])->middleware('auth:sanctum','is_admin');
Route::get('booking/{id}',[BookingController::class,'show']);
Route::post('booking_store',[BookingController::class,'store'])->middleware('auth:sanctum','is_admin');
Route::put('booking/{booking}',[BookingController::class,'update'])->middleware('auth:sanctum','is_admin');
Route::delete('booking/{booking}',[BookingController::class,'deleted'])->middleware('auth:sanctum','is_admin');
Route::patch('booking/{booking}/toggle',[BookingController::class,'toggle'])->middleware('auth:sanctum','is_admin');