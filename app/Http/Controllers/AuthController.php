<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;


class AuthController extends Controller
{
    //Formulário de login
    public function formLogin()
    {
        return view('auth.login');
    }

    //Processa o login
    public function login(Request $request)
    {
        // 1. Validação
        $request->validate([
            'email' => ['required', 'email'],
            'senha' => ['required'],
        ]);

        $credentials = [
            'email' => $request->email,
            'password' => $request->senha, // nome real da coluna
    ];

        //tentar autenticar
        if (Auth::attempt($credentials)) {
             $request->session()->regenerate();
            return redirect('/dashboard');
    }

    return back()->withErrors([
        'email' => 'As credenciais fornecidas não correspondem aos nossos registros.',
    ]);
    }


    public function logout(Request $request)
{
    Auth::logout();

    $request->session()->invalidate();
    $request->session()->regenerateToken();

    return redirect()->route('login');
}
}
