<?php

namespace App\Data\Response;

use App\Models\User;
use Illuminate\Container\Attributes\CurrentUser;
use Spatie\LaravelData\Attributes\DataCollectionOf;
use Spatie\LaravelData\DataCollection;

class DashboardData
{
    public function __construct(
        #[DataCollectionOf(UserResponseData::class)]
        public DataCollection $users,
        #[CurrentUser]
        public User           $currentUser
    )
    {
    }
}
