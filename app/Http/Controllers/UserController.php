<?php

namespace App\Http\Controllers;

use App\Models\Recipe;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    public function index(){
        if(!$user_id=session('user_id')){
            return redirect()->back();
        }
        $recipes=Recipe::all();
        return view('/User.home',compact('recipes'));
    }
    public function show($id){
        if(!$user_id=session('user_id')){
            return redirect()->back();
        }
        $recipe=Recipe::findOrFail($id);
        return view('User.show',compact('recipe'));
    }

    public function LoginForm() {
        return view('User.login');
    }
    public function login(Request $request){
    $request->validate([
        'name' => 'required|string|min:3|max:255',
    ]);
    $user = User::firstOrCreate(['name' => $request->name]);
    session(['user_id' => $user->id]);
    return redirect()->route('user.home');
    }
    public function logout(){
    session()->forget('user_id');
    return redirect()->route('choose');
    }
    public function seeAsUser($id)
    {
    $user = User::findOrFail($id);
    $recipes = Recipe::all();
    session(['user_id'=>$user->id]);
    return view('User.home', ['recipes' => $recipes,'user'=>$user]);
    }
    public function backToAdmin()
    {
    if (Auth::guard('admin')->check()) {
        session()->forget('user_id');
        return redirect()->route('admin.recipes.index');
    }
    return redirect()->route('admin.login');
    }
}
