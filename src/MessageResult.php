<?php

declare(strict_types=1);

namespace SignalHub;

final class MessageResult
{
    public function __construct(
        public readonly string $token,
        public readonly string $status,
        public readonly int $deliveriesCount,
    ) {}

    /**
     * @param array<string, mixed> $data
     */
    public static function fromArray(array $data): self
    {
        if (!is_string($data['token'] ?? null) || !is_string($data['status'] ?? null) || !is_int($data['deliveries_count'] ?? null)) {
            throw new SignalHubException('SignalHub returned an unexpected response payload.', responseData: $data);
        }

        return new self($data['token'], $data['status'], $data['deliveries_count']);
    }
}
