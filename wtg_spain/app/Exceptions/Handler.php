<?php

namespace App\Exceptions;

use Illuminate\Foundation\Exceptions\Handler as HandlerAlias;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class Handler extends HandlerAlias
{
    public function register(): void
    {
        $this->renderable(function (ValidationException $e, Request $request) {
            if ($request->expectsJson()) {
                return response()->json([
                    'message' => 'validation exception',
                    'errors' => $e->errors(),
                ], 422);
            }
            return null;
        });
    }
}
