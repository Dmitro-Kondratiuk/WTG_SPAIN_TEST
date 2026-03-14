<?php

namespace App\Data\Request;

use App\Models\User;
use Spatie\LaravelData\Attributes\Validation\Max;
use Spatie\LaravelData\Attributes\Validation\Min;
use Spatie\LaravelData\Data;
use Symfony\Contracts\Service\Attribute\Required;

class LoginRequestData extends Data
{
    #[Required, Max(User::LEN_EMAIL)]
    public string $email;
    #[Required, Min(8)]
    public string $password;
}
