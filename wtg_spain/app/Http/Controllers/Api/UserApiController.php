<?php

namespace App\Http\Controllers\Api;

use App\Models\User;
use App\Services\UserService;
use Illuminate\Container\Attributes\CurrentUser;
use Spatie\LaravelData\DataCollection;
use Spatie\RouteAttributes\Attributes\Get;
use Spatie\RouteAttributes\Attributes\Prefix;

#[Prefix('/api/users')]
readonly class UserApiController
{
    public function __construct(private readonly UserService $service)
    {
    }

    #[Get('/')]
    public function index(#[CurrentUser] User $user): DataCollection
    {
        return $this->service->getUsers($user);
    }

    #[Get('/unread-messages')]
    public function unreadMessages(#[CurrentUser] User $user)
    {
        $messages = $user
            ->unreadMessages()
            ->with('sender')
            ->get();

        return response()->json($messages);
    }
}
