<?php

namespace App\Domain\Exceptions\Category;

use DomainException;
use Illuminate\Http\JsonResponse;
use Throwable;

class CategoryNotFoundException extends DomainException
{
    public function __construct(
        string $message = 'Категория не найдена.',
        int $code = 0,
        ?Throwable $previous = null
    ) {
        parent::__construct($message, $code, $previous);
    }

    public function render(): JsonResponse
    {
        return response()->json([
            'message' => $this->message,
        ], 404);
    }
}
