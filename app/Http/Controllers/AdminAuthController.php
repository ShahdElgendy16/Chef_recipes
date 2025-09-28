<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests\AdminLoginRequest;
use App\Models\Admin;
use Illuminate\Support\Facades\Hash;

class AdminAuthController extends Controller
{
    public function ShowLoginForm() {
        return view('admin.login');
    }
    public function login(AdminLoginRequest $request){
        $credentials=$request->only('email','password');
        $authin=Auth::guard('admin')->attempt($credentials,$request->filled('remember'));
        if($authin){
            $request->session()->regenerate();
            session(['admin_id'=>Auth::guard('admin')->id()]);
            return redirect()->intended(route('admin.recipes.index'));
        }
        $admin = Admin::where('email', $credentials['email'])->first();
        if (!$admin) {
            return back()->withErrors(['email' => 'Invalid email'])->withInput();
        }
        if (!Hash::check($credentials['password'], $admin->password)) {
            return back()->withErrors(['password' => 'Invalid password'])->withInput();
        }
    }
    public function logout(Request $request){
        Auth::guard('admin')->logout();
        $request->session()->forget('admin_id');
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('choose');
    }
}
