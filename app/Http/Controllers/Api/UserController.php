<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Recipe;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index(){
        $recipes=Recipe::all();
        return response()->json(
        [    'message'=>"Success",
            'data'=>$recipes
        ]);
    }
    public function show($id){
        $recipe=Recipe::find($id);
        return response()->json(
        [    'message'=>"Success",
            'data'=>$recipe
        ]);
    }

}
