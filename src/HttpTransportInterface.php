<?php

declare(strict_types=1);

namespace SignalHub;

interface HttpTransportInterface
{
    /**
     * @param array<string, mixed> $payload
     */
    public function postJson(string $url, array $payload, int $timeoutSeconds): HttpTransportResponse;
}
