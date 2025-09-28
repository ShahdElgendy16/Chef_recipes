<?php

namespace App\Http\Controllers;

use App\Models\Favourite;
use App\Models\User;
use App\Http\Controllers\Controller;

class FavouriteController extends Controller
{
    public function index($user_id){
        $user=User::findOrFail($user_id);
        $favourites=$user->favourites()->with('recipe')->get();
        return view('User.favourites', compact('favourites'));
    }
    public function toggle($recipe_id)
    {
        $user_id = session('user_id');

        if (!$user_id) {
        return redirect()->route('user.loginForm')->with('error', 'You must login first.');
        }

        $favourite = Favourite::where('user_id', $user_id)->where('recipe_id', $recipe_id)->first();
            if ($favourite) {
                $favourite->delete();
            return redirect()->back()->with('info', 'Recipe removed from favourites!');
            } else {
                Favourite::create([
                'user_id' => $user_id,
                'recipe_id' => $recipe_id
                ]);
                return redirect()->back()->with('success', 'Recipe added to favourites!');
            }
    }

    public function allFavourites()
    {
    $users =User::with('favourites.recipe')->get();
    return view('recipes.allFavourites', compact('users'));
    }
}