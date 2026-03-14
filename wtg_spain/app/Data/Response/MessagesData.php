<?php

namespace App\Data\Response;

use Spatie\LaravelData\Data;
use Spatie\LaravelData\Optional;

class MessagesData extends Data
{
    public function __construct(
        public int                       $id,
        public string                    $body,
        public UserResponseData|Optional $sender,
        public UserResponseData|Optional $recipient,
        public string                    $created_at,
    )
    {
    }
}
