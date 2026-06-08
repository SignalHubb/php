<?php

declare(strict_types=1);

namespace SignalHub;

final class Client
{
    private const DEFAULT_BASE_URL = 'https://signalhub.pro';

    private readonly string $sourceToken;
    private readonly string $baseUrl;
    private readonly HttpTransportInterface $transport;

    public function __construct(
        string $sourceToken,
        ?string $baseUrl = null,
        ?HttpTransportInterface $transport = null,
        private readonly int $timeoutSeconds = 10,
    ) {
        $sourceToken = trim($sourceToken);

        if ('' === $sourceToken) {
            throw new \InvalidArgumentException('SignalHub source token cannot be empty.');
        }

        if ($timeoutSeconds <= 0) {
            throw new \InvalidArgumentException('SignalHub timeout must be greater than zero.');
        }

        $this->sourceToken = $sourceToken;
        $this->baseUrl = rtrim($baseUrl ?? self::DEFAULT_BASE_URL, '/');
        $this->transport = $transport ?? new StreamHttpTransport();
    }

    public function send(Message $message): MessageResult
    {
        return $this->sendPayload($message->toPayload());
    }

    /**
     * @param array<string, mixed> $payload
     */
    public function sendPayload(array $payload): MessageResult
    {
        $payload = $this->normalizePayload($payload);

        if (!isset($payload['text']) || !is_scalar($payload['text']) || '' === trim((string) $payload['text'])) {
            throw new \InvalidArgumentException('SignalHub payload must include a non-empty text field.');
        }

        $response = $this->transport->postJson($this->messagesUrl(), $payload, $this->timeoutSeconds);
        $responseData = $this->decodeResponse($response);

        if ($response->statusCode < 200 || $response->statusCode >= 300) {
            $message = is_string($responseData['error'] ?? null) ? $responseData['error'] : sprintf('SignalHub API returned HTTP %d.', $response->statusCode);

            throw new SignalHubException($message, $response->statusCode, $responseData);
        }

        return MessageResult::fromArray($responseData);
    }

    private function messagesUrl(): string
    {
        return sprintf('%s/api/source/%s/messages', $this->baseUrl, rawurlencode($this->sourceToken));
    }

    /**
     * @return array<string, mixed>
     */
    private function decodeResponse(HttpTransportResponse $response): array
    {
        try {
            $data = json_decode($response->body, true, 512, JSON_THROW_ON_ERROR);
        } catch (\JsonException $exception) {
            throw new SignalHubException('SignalHub returned invalid JSON.', $response->statusCode, previous: $exception);
        }

        if (!is_array($data)) {
            throw new SignalHubException('SignalHub returned an unexpected JSON value.', $response->statusCode);
        }

        $result = [];

        foreach ($data as $key => $value) {
            if (is_string($key)) {
                $result[$key] = $value;
            }
        }

        return $result;
    }

    /**
     * @param array<string, mixed> $payload
     *
     * @return array<string, mixed>
     */
    private function normalizePayload(array $payload): array
    {
        foreach ($payload as $key => $value) {
            if ($value instanceof MessagePriority || $value instanceof MessageLevel) {
                $payload[$key] = $value->value;
            }
        }

        return $payload;
    }
}
