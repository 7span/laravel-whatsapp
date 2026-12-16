<?php

declare(strict_types=1);

namespace SevenSpan\WhatsApp\Exceptions;

use Exception;
use Illuminate\Http\JsonResponse;

class InvalidArgumentException extends Exception
{
    public function __construct(string $message, int $code = 400)
    {
        $this->message = $message;
        $this->code = $code;
    }

    public function render(): JsonResponse
    {
        return response()->json(['message' => $this->getMessage()], $this->getCode());
    }
}
