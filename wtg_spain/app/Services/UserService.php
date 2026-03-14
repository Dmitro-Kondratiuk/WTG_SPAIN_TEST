<?php

namespace App\Services;

use App\Data\Response\UserResponseData;
use App\Models\User;
use Spatie\LaravelData\DataCollection;

class UserService
{
    public function getUsers(User $user): DataCollection
    {
        return UserResponseData::collect(
            User::where('id', '!=', $user->id)->get(),
            DataCollection::class)->wrap('data');
    }
}
