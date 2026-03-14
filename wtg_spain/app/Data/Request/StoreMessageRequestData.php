<?php

namespace App\Data\Request;

use App\Models\User;
use App\Rules\NotTheSameUser;
use Spatie\LaravelData\Attributes\Validation\Exists;
use Spatie\LaravelData\Attributes\Validation\Max;
use Spatie\LaravelData\Attributes\Validation\Required;
use Spatie\LaravelData\Attributes\Validation\Rule;
use Spatie\LaravelData\Attributes\Validation\StringType;
use Spatie\LaravelData\Data;

class StoreMessageRequestData extends Data
{
    public ?int $sender_id = null;

    public function __construct(
        #[Required, Exists('users', 'id'), Rule(new NotTheSameUser())]
        public int    $recipient_id,
        #[Required, StringType, Max(1000)]
        public string $body
    )
    {
    }


}

