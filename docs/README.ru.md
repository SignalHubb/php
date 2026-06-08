# SignalHub PHP SDK

PHP-клиент для отправки алертов и событий приложения в [SignalHub](https://signalhub.pro).

Документация: [English](../README.md) | Русский | [Bahasa Indonesia](README.id.md)

SDK отправляет сообщения во входящий API источников SignalHub:

```text
POST https://signalhub.pro/api/source/{sourceToken}/messages
```

## Требования

- PHP 8.1 или новее
- `ext-json`
- исходящий HTTPS-доступ к `signalhub.pro`

Транспорт по умолчанию использует PHP streams. Пакету не нужны Guzzle, Symfony или другой HTTP-клиент.

## Установка

После публикации пакета:

```bash
composer require signalhub/php-sdk
```

До публикации можно подключить пакет локально:

```json
{
  "repositories": [
    {
      "type": "path",
      "url": "../signalhub-php-sdk"
    }
  ],
  "require": {
    "signalhub/php-sdk": "*"
  }
}
```

Затем выполните:

```bash
composer update signalhub/php-sdk
```

## Source Token

Создайте source в панели SignalHub и выберите интеграцию `PHP SDK`. Скопируйте source token и передайте его в `SignalHub\Client`.

Не храните source token в коде и не коммитьте его в репозиторий. Используйте переменные окружения или secret manager.

## Быстрый старт

```php
<?php

require __DIR__.'/vendor/autoload.php';

use SignalHub\Client;
use SignalHub\Message;
use SignalHub\MessageLevel;
use SignalHub\MessagePriority;
use SignalHub\SignalHubException;

$client = new Client($_ENV['SIGNALHUB_SOURCE_TOKEN']);
$message = Message::create('Gateway callback did not respond in time')
    ->withTitle('Payment webhook timeout')
    ->withPriority(MessagePriority::High)
    ->withLevel(MessageLevel::Error);

try {
    $result = $client->send($message);

    echo sprintf("SignalHub accepted message %s with status %s\n", $result->token, $result->status);
} catch (SignalHubException $exception) {
    echo sprintf("SignalHub error: %s\n", $exception->getMessage());
}
```

## Полный payload

`Message` можно использовать как небольшой immutable builder для payload.

```php
$message = Message::create('p95 latency is above <b>1500 ms</b>')
    ->withTitle('Checkout latency is high')
    ->withPriority(MessagePriority::Urgent)
    ->withLevel(MessageLevel::Warning)
    ->with('imageUrls', [
        'https://example.com/charts/checkout-latency.png',
    ])
    ->withData([
        'metadata' => [
            'service' => 'checkout',
            'region' => 'eu-central',
        ],
    ]);

$result = $client->send($message);
```

Если у вас уже есть готовый массив payload, используйте `sendPayload()`.

```php
$result = $client->sendPayload([
    'title' => 'Checkout latency is high',
    'text' => 'p95 latency is above <b>1500 ms</b>',
    'priority' => MessagePriority::Urgent,
    'level' => MessageLevel::Warning,
    'metadata' => [
        'service' => 'checkout',
        'region' => 'eu-central',
    ],
]);
```

Поле `text` обязательно. SignalHub принимает обычный текст и безопасный набор HTML-тегов для форматирования: `<b>`, `<i>`, `<a>`, `<br>`.

## Собственный host и timeout

По умолчанию используется `https://signalhub.pro`. Для staging или self-hosted окружения передайте другой host.

```php
$client = new Client(
    sourceToken: $_ENV['SIGNALHUB_SOURCE_TOKEN'],
    baseUrl: 'https://signalhub.pro',
    timeoutSeconds: 5,
);
```

## Обработка ошибок

Ошибки API и transport-ошибки выбрасываются как `SignalHubException`.

```php
try {
    $client->send(Message::create('Database replica lag is above threshold'));
} catch (SignalHubException $exception) {
    $statusCode = $exception->statusCode();
    $responseData = $exception->responseData();
}
```

`statusCode()` возвращает HTTP-статус, если он доступен. `responseData()` возвращает декодированный ответ API, если он был получен.

## API

### `Client::__construct()`

```php
new Client(
    string $sourceToken,
    ?string $baseUrl = null,
    ?HttpTransportInterface $transport = null,
    int $timeoutSeconds = 10,
)
```

Создаёт клиент для одного SignalHub source.

### `Client::send()`

```php
send(Message $message): MessageResult
```

Отправляет объект сообщения.

Частые поля payload:

- `title`: заголовок сообщения
- `priority`: одно из значений `MessagePriority::*`
- `level`: одно из значений `MessageLevel::*`
- `imageUrls`: список публичных URL изображений
- `fileUrls`: список публичных URL файлов
- `actions`: metadata действий
- любые дополнительные metadata-поля, которые использует ваш SignalHub workflow

### `Client::sendPayload()`

```php
sendPayload(array $payload): MessageResult
```

Отправляет полный payload. В payload должно быть непустое поле `text`.

### `Message`

```php
Message::create('Text')
    ->withTitle('Title')
    ->withPriority(MessagePriority::High)
    ->withLevel(MessageLevel::Error)
    ->with('metadata', ['service' => 'billing']);
```

Immutable builder сообщения для `Client::send()`.

`withPriority()` принимает `MessagePriority|null`. `withLevel()` принимает `MessageLevel|null`.

### `MessageResult`

```php
$result->token;
$result->status;
$result->deliveriesCount;
```

Результат принятого SignalHub сообщения.

## Разработка

Установить зависимости:

```bash
composer install
```

Запустить все проверки:

```bash
composer all
```

Отдельные проверки:

```bash
composer cs:check
composer phpstan
composer test
```

## Релиз

1. Создайте публичный репозиторий для пакета, например `signalhub/php-sdk`.
2. Залейте эту директорию как корень репозитория.
3. Проверьте `support.source` и `support.issues` в `composer.json`.
4. Запустите `composer validate --strict` и `composer all`.
5. Создайте тег первого релиза, например `v0.1.0`.
6. Добавьте репозиторий в Packagist как `signalhub/php-sdk`.

## Лицензия

MIT. См. [LICENSE](../LICENSE).
