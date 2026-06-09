<?php

declare(strict_types=1);

namespace SignalHub;

final class SignalHubException extends \RuntimeException
{
    /**
     * @param array<string, mixed>|null $responseData
     */
    public function __construct(
        string $message,
        private readonly ?int $statusCode = null,
        private readonly ?array $responseData = null,
        ?\Throwable $previous = null,
    ) {
        parent::__construct($message, 0, $previous);
    }

    public function statusCode(): ?int
    {
        return $this->statusCode;
    }

    /**
     * @return array<string, mixed>|null
     */
    public function responseData(): ?array
    {
        return $this->responseData;
    }
}
