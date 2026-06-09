<?php

declare(strict_types=1);

namespace SignalHub\Tests;

use PHPUnit\Framework\TestCase;
use SignalHub\Client;
use SignalHub\HttpTransportResponse;
use SignalHub\Message;
use SignalHub\MessageLevel;
use SignalHub\MessagePriority;
use SignalHub\SignalHubException;
use SignalHub\Tests\Support\FakeTransport;

final class ClientTest extends TestCase
{
    public function testSendPostsMessageObjectToSignalHubApi(): void
    {
        $transport = new FakeTransport(new HttpTransportResponse(202, '{"token":"aabbccddeeff0011","status":"processing","deliveries_count":2}'));
        $client = new Client('source-token', transport: $transport);
        $message = Message::create('CPU high')
            ->withTitle('Infra alert')
            ->withPriority(MessagePriority::High)
            ->withLevel(MessageLevel::Warning)
            ->withData([
                'metadata' => ['host' => 'node-12'],
            ]);

        $result = $client->send($message);

        self::assertSame('aabbccddeeff0011', $result->token);
        self::assertSame('processing', $result->status);
        self::assertSame(2, $result->deliveriesCount);
        self::assertSame('https://signalhub.pro/api/source/source-token/messages', $transport->url);
        self::assertSame([
            'metadata' => ['host' => 'node-12'],
            'text' => 'CPU high',
            'title' => 'Infra alert',
            'priority' => 'high',
            'level' => 'warning',
        ], $transport->payload);
        self::assertSame(10, $transport->timeoutSeconds);
    }

    public function testSendAcceptsMessageObject(): void
    {
        $transport = new FakeTransport(new HttpTransportResponse(202, '{"token":"1122334455667788","status":"queued","deliveries_count":1}'));
        $client = new Client('source-token', transport: $transport);
        $message = Message::create('Checkout latency is high')
            ->withTitle('Checkout latency')
            ->withPriority(MessagePriority::Urgent)
            ->withLevel(MessageLevel::Warning)
            ->with('imageUrls', ['https://example.com/latency.png'])
            ->withData([
                'metadata' => ['service' => 'checkout'],
            ]);

        $result = $client->send($message);

        self::assertSame('1122334455667788', $result->token);
        self::assertSame([
            'imageUrls' => ['https://example.com/latency.png'],
            'metadata' => ['service' => 'checkout'],
            'text' => 'Checkout latency is high',
            'title' => 'Checkout latency',
            'priority' => 'urgent',
            'level' => 'warning',
        ], $transport->payload);
    }

    public function testSendPayloadThrowsSignalHubExceptionForApiError(): void
    {
        $transport = new FakeTransport(new HttpTransportResponse(422, '{"error":"Field \"text\" is required."}'));
        $client = new Client('source-token', 'https://example.com', $transport);

        try {
            $client->sendPayload(['text' => 'broken']);
            self::fail('Expected SignalHubException.');
        } catch (SignalHubException $exception) {
            self::assertSame('Field "text" is required.', $exception->getMessage());
            self::assertSame(422, $exception->statusCode());
            self::assertSame(['error' => 'Field "text" is required.'], $exception->responseData());
        }
    }

    public function testSendPayloadAcceptsEnumValues(): void
    {
        $transport = new FakeTransport(new HttpTransportResponse(202, '{"token":"9988776655443322","status":"processing","deliveries_count":1}'));
        $client = new Client('source-token', transport: $transport);

        $client->sendPayload([
            'text' => 'Memory pressure',
            'priority' => MessagePriority::High,
            'level' => MessageLevel::Critical,
        ]);

        self::assertSame([
            'text' => 'Memory pressure',
            'priority' => 'high',
            'level' => 'critical',
        ], $transport->payload);
    }
}
