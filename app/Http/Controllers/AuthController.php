<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function login(Request $request) {
        $request->validate([
            'name' => 'required|max:50',
            'password' => 'required|max:50',
        ]);
        if(Auth::attempt($request->only('name', 'password'))){
            return redirect()->intended('/homeAdmin');
        }

        return back()->with('failed', 'nama atau password salah');
    }


    public function logout() {
        Auth::logout();
        return redirect('/');
    }
}
