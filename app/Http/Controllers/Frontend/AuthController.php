<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AuthController extends Controller
{
    public function login(Request $request){
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|min:8',
        ]);
        $credentials = $request->only('email', 'password');

        if (Auth::attempt($credentials)) {
            $user = Auth::user();

            if ($user->role === 'admin') {
                return redirect()->intended('/dashboard');
            } elseif ($user->role === 'agent') {
                return redirect()->intended('/agent/dashboard');
            } else {
                Auth::logout();
                return redirect('/')->withErrors(['role' => 'Unauthorized role.']);
            }
        }

        return back()->with('error','Invalid Credential');
    }

    public function showLogin() {
        return view('auth.login');
    }

    public function logout(Request $request){
        Auth::logout();
         $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }
}
