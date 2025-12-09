<?php

namespace App\Http\Controllers;

use App\Enums\UserRole;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function index()
    {
        if(Auth::check()){
            if(Auth::user()->user_type===UserRole::getValue(UserRole::Admin)){
                return redirect()->route('event.index');
            }
        }
        return view('login.index');
    }
    public function authenticate(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|min:8',
        ]);

        // Attempt login
        if (Auth::attempt(['email' => $request->email, 'password' => $request->password])) {
            if(Auth::user()->user_type===UserRole::getValue(UserRole::Admin)){
                return redirect()->route('event.index');
            }
        }
      
        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
            ])->withInput();
        
    }
    public function logout(Request $request)
    {
        Auth::logout();
        return view('login.index');
    }
}
