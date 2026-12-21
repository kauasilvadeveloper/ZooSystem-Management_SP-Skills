<?php

namespace App\Http\Controllers;

use App\Http\Requests\UserRegisterRequest;
use App\Models\User;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function showRegister()
    {
        return view('register');
    }

    public function register(UserRegisterRequest $request)
    {
        $credentials = $request->validated();

        User::create($credentials);

        return redirect()->route('login')->with('success', 'Usuário criado com sucesso!');
    }

    public function showLogin()
    {
        if (auth()->check()) {
            return redirect()->route('dashboard');
        }

        return view('login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required',
            'password' => 'required',
        ], [
            'email.required' => 'O campo email é obrigatório',
            'password.required' => 'O campo senha é obrigatório',
        ]);

        if (! auth()->attempt($credentials)) {
            return back()->withErrors(['error' => 'Email ou Senha de acesso inválidos']);
        }

        return redirect()->route('dashboard')->with('success', 'Login efetuado com sucesso!');
    }
}
