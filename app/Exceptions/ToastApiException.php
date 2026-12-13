<?php

declare(strict_types=1);

namespace App\Exceptions;

use RuntimeException;
use Throwable;

class ToastApiException extends RuntimeException
{
    public function __construct(
        string $message,
        public readonly ?int $statusCode = null,
        public readonly array $responseData = [],
        ?Throwable $previous = null,
    ) {
        parent::__construct(
            $message,
            $statusCode ?? 0,
            $previous
        );
    }
}