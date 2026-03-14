<?php

namespace App\Http\Controllers;

use App\Data\Response\DashboardData;
use App\Models\User;
use App\Services\UserService;
use Illuminate\Container\Attributes\CurrentUser;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
use Spatie\RouteAttributes\Attributes\Get;
use Spatie\RouteAttributes\Attributes\Prefix;

#[Prefix('/users')]
class UserController
{
    public function __construct(private readonly UserService $service)
    {
    }

    #[Get('/dashboard', name: 'dashboard')]
    public function dashboard(#[CurrentUser] User $user)
    {
        $response = new DashboardData($this->service->getUsers($user), $user);
        return view('dashboard',
            compact('response')
        );
    }


    #[Get('/logout', name: 'logout')]
    public function logout(Request $request)
    {
        auth()->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::route('login');
    }
}
