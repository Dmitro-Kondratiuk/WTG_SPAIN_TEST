<?php

namespace App\Http\Controllers\Api;

use App\Data\Request\StoreMessageRequestData;
use App\Data\Response\MessagesData;
use App\Models\User;
use App\Services\MessageService;
use Illuminate\Container\Attributes\CurrentUser;
use Spatie\LaravelData\DataCollection;
use Spatie\LaravelData\PaginatedDataCollection;
use Spatie\RouteAttributes\Attributes\Get;
use Spatie\RouteAttributes\Attributes\Post;
use Spatie\RouteAttributes\Attributes\Prefix;
use Spatie\RouteAttributes\Attributes\WhereNumber;

#[Prefix('/api/messages')]
readonly class MessageApiController
{
    public function __construct(private readonly MessageService $service)
    {
    }

    #[Get('/{user}'), WhereNumber('user')]
    public function index(User $user, #[CurrentUser] User $currentUser): DataCollection
    {
        return $this->service->getMessageFromUserForAuthUser($user, $currentUser);
    }

    #[Post('/')]
    public function store(StoreMessageRequestData $data, #[CurrentUser] User $currentUser): MessagesData
    {
        $data->sender_id = $currentUser->id;
        return $this->service->createMessage($data);
    }

    #[Get('/all')]
    public function all(#[CurrentUser] User $currentUser): DataCollection
    {
        return $this->service->getAllMessage($currentUser);
    }
}
