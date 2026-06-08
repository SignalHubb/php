<?php

declare(strict_types=1);

namespace SignalHub;

final class StreamHttpTransport implements HttpTransportInterface
{
    /**
     * @param array<string, mixed> $payload
     */
    public function postJson(string $url, array $payload, int $timeoutSeconds): HttpTransportResponse
    {
        $body = json_encode($payload, JSON_THROW_ON_ERROR | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
        $context = stream_context_create([
            'http' => [
                'method' => 'POST',
                'header' => "Content-Type: application/json\r\nAccept: application/json\r\n",
                'content' => $body,
                'ignore_errors' => true,
                'timeout' => $timeoutSeconds,
            ],
        ]);

        $responseBody = @file_get_contents($url, false, $context);

        if (false === $responseBody) {
            $error = error_get_last();
            $message = is_array($error) ? $error['message'] : 'transport error';

            throw new SignalHubException(
                sprintf('SignalHub request failed: %s', $message),
            );
        }

        return new HttpTransportResponse($this->extractStatusCode($http_response_header), $responseBody);
    }

    /**
     * @param list<string> $headers
     */
    private function extractStatusCode(array $headers): int
    {
        $statusLine = $headers[0] ?? '';

        if (preg_match('/^HTTP\/\S+\s+(\d{3})\b/', $statusLine, $matches)) {
            return (int) $matches[1];
        }

        return 0;
    }
}
