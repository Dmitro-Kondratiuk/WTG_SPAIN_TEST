<?php

namespace App\Data\Request;

use App\Models\User;
use Spatie\LaravelData\Attributes\Validation\Confirmed;
use Spatie\LaravelData\Attributes\Validation\Max;
use Spatie\LaravelData\Attributes\Validation\Min;
use Spatie\LaravelData\Attributes\Validation\Required;
use Spatie\LaravelData\Attributes\Validation\Unique;
use Spatie\LaravelData\Data;

class RegisterRequestData extends Data
{
    #[Required, Max(User::LEN_NAME)]
    public string $name;
    #[Required, Max(User::LEN_EMAIL), Unique(User::class, 'email')]
    public string $email;
    #[Required, Min(8), Confirmed]
    public string $password;
}
