<?php

declare(strict_types=1);

namespace SignalHub\Tests\Support;

use SignalHub\HttpTransportInterface;
use SignalHub\HttpTransportResponse;

final class FakeTransport implements HttpTransportInterface
{
    public ?string $url = null;

    /**
     * @var array<string, mixed>|null
     */
    public ?array $payload = null;

    public ?int $timeoutSeconds = null;

    public function __construct(
        private readonly HttpTransportResponse $response,
    ) {}

    /**
     * @param array<string, mixed> $payload
     */
    public function postJson(string $url, array $payload, int $timeoutSeconds): HttpTransportResponse
    {
        $this->url = $url;
        $this->payload = $payload;
        $this->timeoutSeconds = $timeoutSeconds;

        return $this->response;
    }
}
