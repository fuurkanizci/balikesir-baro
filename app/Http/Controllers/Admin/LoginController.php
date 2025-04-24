<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class LoginController extends Controller
{
    public function loginPageShow()
    {
        if(!Auth::check()){
            return view('admin.auth.login');
        }
        return redirect()->route('admin.dashboard.index');

    }
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ], [
            'email.required' => 'Email adresi zorunludur.',
            'email.email' => 'Geçerli bir email adresi giriniz.',
            'password.required' => 'Şifre zorunludur.'
        ]);

        $user = \App\Models\User::where('email', $request->email)->first();

        if (!$user) {
            return response()->json(['error' => 'Email adresi hatalı.'], 401);
        }

        if (!Auth::guard('admin')->attempt($request->only('email', 'password'))) {
            return response()->json(['error' => 'Şifre hatalı.'], 401);
        }

        $request->session()->regenerate();
        return response()->json(['message' => 'Başarıyla giriş yapıldı.'], 200);
    }


}
