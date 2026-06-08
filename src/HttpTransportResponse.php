<?php

declare(strict_types=1);

namespace SignalHub;

final class HttpTransportResponse
{
    public function __construct(
        public readonly int $statusCode,
        public readonly string $body,
    ) {}
}
