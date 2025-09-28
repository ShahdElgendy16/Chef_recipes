<?php

use App\Http\Controllers\Api\FavouriteController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\UserController;



Route::get('/recipes',[UserController::class,'index']);
Route::get('/recipes/{id}',[UserController::class,'show']);

Route::post('/favourite/{recipe_id}',[FavouriteController::class,'store']);
Route::delete(('/favourite/{recipe_id}'),[FavouriteController::class,'destroy']);
Route::get('/my-favourites',[FavouriteController::class,'index']);
