<?php

namespace App\Http\Controllers;

use App\Http\Requests\UserRegisterRequest;
use App\Models\User;
use Illuminate\Http\Request;

class AuthController extends Controller
{

    public function showRegister()
    {
        return view("register");
    }

    public function register(UserRegisterRequest $request)
    {
        $credentials = $request->validated();

        User::create($credentials);

        return redirect()->route("register")->with("success", "Usuário criado com sucesso!");
    }
}
