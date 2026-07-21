<?php

namespace App\Http\Controllers;

use App\Http\Requests\UserRegisterRequest;
use Illuminate\Http\Request;

class AuthController extends Controller
{

    public function showRegister()
    {
        return view("register");
    }

    public function register(UserRegisterRequest $request)
    {

    }
}
