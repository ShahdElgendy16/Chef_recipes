<?php

use App\Http\Controllers\FavouriteController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\RecipeController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminAuthController;



Route::get('/', function () {
    return view('choose');
})->name('choose');

Route::prefix('admin')->name('admin.')->group(function(){
    Route::get('login',[AdminAuthController::class,'showLoginForm'])->name('login');
    Route::post('login',[AdminAuthController::class,'login'])->name('login.post');

    Route::middleware(['admin'])->group(function(){
    Route::resource('recipes',RecipeController::class);
    Route::post('logout',[AdminAuthController::class,'logout'])->name('logout');
    Route::get('/see-as-user/{id}', [UserController::class, 'seeAsUser'])->name('seeAsUser');
    Route::get('/back-to-admin', [UserController::class, 'backToAdmin'])->name('backToAdmin');
    Route::get('/favourites', [FavouriteController::class, 'allFavourites'])->name('allFavourites');
    });
});

Route::get('/login', [UserController::class, 'loginForm'])->name('user.loginForm');
Route::post('/login', [UserController::class, 'login'])->name('user.login');
Route::get('/logout', [UserController::class, 'logout'])->name('user.logout');

Route::get('/user',[UserController::class,'index'])->name('user.home');
Route::get('/recipes/{id}',[UserController::class,'show'])->name('user.recipe.show');

Route::post('/recipes/{id}/favourite', [FavouriteController::class, 'toggle'])->name('favourites.toggle');
Route::get('/my-favourites/{user_id}',[FavouriteController::class,'index'])->name('fav.index');
