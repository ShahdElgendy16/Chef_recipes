<?php

namespace App\Http\Controllers\Api;

use App\Models\Favourite;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class FavouriteController extends Controller
{
    public function index(Request $request){
        $user_id=$request->user_id;
        $favourite=Favourite::with('recipe')->where('user_id',$user_id)->get();
        return response()->json([
            'message'=>"Success",
            'data'=>$favourite
        ]);
    }
    public function store(Request $request,$recipe_id){
        $user_id=$request->user_id;
        $exists = Favourite::where('user_id', $user_id)->where('recipe_id', $recipe_id)->first();
        if ($exists) {
            return response()->json([
                'status' => false,
                'message' => 'Already in favourites'
            ], 400);
        }
        $favourite = Favourite::create([
            'user_id' => $user_id,
            'recipe_id' => $recipe_id
        ]);
        return response()->json([
            'status' => true,
            'message'=>"Add to favourites",
        ]);
    }
    public function destroy(Request $request, $recipe_id)
    {
        $user_id = $request->user_id;
        $favourite = Favourite::where('user_id', $user_id)->where('recipe_id', $recipe_id)->first();
        $favourite->delete();
        return response()->json([
            'status' => true,
            'message' => 'Removed from favourites'
        ]);
    }
}
