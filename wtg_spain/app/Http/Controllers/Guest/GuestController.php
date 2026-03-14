<?php

namespace App\Http\Controllers\Guest;

use App\Data\Request\LoginRequestData;
use App\Data\Request\RegisterRequestData;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Redirect;
use Spatie\RouteAttributes\Attributes\Get;
use Spatie\RouteAttributes\Attributes\Post;
use Spatie\RouteAttributes\Attributes\Prefix;

#[Prefix('/guest')]
class GuestController
{
    #[Get('/register', name: 'register')]
    public function showRegister()
    {
        return view('auth.register');
    }

    #[Post('/register', name: 'register.store')]
    public function register(RegisterRequestData $data, User $user)
    {
        Auth::login($user->create($data->all()));
        return Redirect::route('dashboard');
    }

    #[Get('/login', name: 'login')]
    public function showLogin()
    {
        return view('auth.login');
    }

    #[Post('/login', name: 'login.auth')]
    public function login(LoginRequestData $data)
    {
        if (auth()->attempt($data->all())) {
            return Redirect::route('dashboard');
        }
        return Redirect::back()->withErrors([
            'email' => 'Неправильний email або пароль.',
        ]);
    }

}
