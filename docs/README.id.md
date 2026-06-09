# SignalHub PHP SDK

Klien PHP untuk mengirim alert aplikasi dan notifikasi event ke [SignalHub](https://signalhub.pro).

Dokumentasi: [English](../README.md) | [Русский](README.ru.md) | Bahasa Indonesia

SDK ini mengirim pesan ke incoming source API SignalHub:

```text
POST https://signalhub.pro/api/source/{sourceToken}/messages
```

## Persyaratan

- PHP 8.1 atau lebih baru
- `ext-json`
- akses HTTPS keluar ke `signalhub.pro`

Transport default menggunakan PHP streams. Paket ini tidak membutuhkan Guzzle, Symfony, atau HTTP client lain.

## Instalasi

Setelah paket dipublikasikan:

```bash
composer require signalhub/php-sdk
```

Sebelum publikasi, paket dapat dipasang secara lokal:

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

Lalu jalankan:

```bash
composer update signalhub/php-sdk
```

## Source Token

Buat source di panel SignalHub dan pilih integrasi `PHP SDK`. Salin source token dan berikan ke `SignalHub\Client`.

Jangan simpan source token di kode dan jangan commit token ke repository. Gunakan environment variable atau secret manager.

## Quick Start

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

## Mengirim Payload Lengkap

Gunakan `Message` sebagai immutable payload builder kecil.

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

Gunakan `sendPayload()` jika Anda sudah memiliki payload lengkap dalam bentuk array.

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

Field `text` wajib diisi. SignalHub menerima teks biasa dan subset HTML aman untuk format pesan: `<b>`, `<i>`, `<a>`, `<br>`.

## Host dan Timeout Kustom

Host default adalah `https://signalhub.pro`. Gunakan host kustom untuk staging atau deployment self-hosted.

```php
$client = new Client(
    sourceToken: $_ENV['SIGNALHUB_SOURCE_TOKEN'],
    baseUrl: 'https://signalhub.pro',
    timeoutSeconds: 5,
);
```

## Penanganan Error

Kegagalan API dan transport dilempar sebagai `SignalHubException`.

```php
try {
    $client->send(Message::create('Database replica lag is above threshold'));
} catch (SignalHubException $exception) {
    $statusCode = $exception->statusCode();
    $responseData = $exception->responseData();
}
```

Gunakan `statusCode()` untuk membaca status HTTP jika tersedia. Gunakan `responseData()` untuk membaca respons API yang sudah didekode jika tersedia.

## Referensi API

### `Client::__construct()`

```php
new Client(
    string $sourceToken,
    ?string $baseUrl = null,
    ?HttpTransportInterface $transport = null,
    int $timeoutSeconds = 10,
)
```

Membuat client untuk satu SignalHub source.

### `Client::send()`

```php
send(Message $message): MessageResult
```

Mengirim objek pesan.

Field payload yang umum:

- `title`: judul pesan
- `priority`: salah satu nilai `MessagePriority::*`
- `level`: salah satu nilai `MessageLevel::*`
- `imageUrls`: daftar URL gambar publik
- `fileUrls`: daftar URL file publik
- `actions`: metadata aksi
- field metadata tambahan yang digunakan oleh workflow SignalHub Anda

### `Client::sendPayload()`

```php
sendPayload(array $payload): MessageResult
```

Mengirim payload lengkap. Payload wajib memiliki field `text` yang tidak kosong.

### `Message`

```php
Message::create('Text')
    ->withTitle('Title')
    ->withPriority(MessagePriority::High)
    ->withLevel(MessageLevel::Error)
    ->with('metadata', ['service' => 'billing']);
```

Immutable message builder yang diterima oleh `Client::send()`.

`withPriority()` menerima `MessagePriority|null`. `withLevel()` menerima `MessageLevel|null`.

### `MessageResult`

```php
$result->token;
$result->status;
$result->deliveriesCount;
```

Mewakili pesan SignalHub yang sudah diterima.

## Pengembangan

Instal dependensi:

```bash
composer install
```

Jalankan semua pemeriksaan:

```bash
composer all
```

Jalankan pemeriksaan secara terpisah:

```bash
composer cs:check
composer phpstan
composer test
```

## Rilis

1. Buat repository publik untuk paket ini, misalnya `signalhub/php-sdk`.
2. Push direktori ini sebagai root repository.
3. Pastikan `support.source` dan `support.issues` di `composer.json` sudah benar.
4. Jalankan `composer validate --strict` dan `composer all`.
5. Buat tag rilis pertama, misalnya `v0.1.0`.
6. Daftarkan repository ke Packagist sebagai `signalhub/php-sdk`.

## Lisensi

MIT. Lihat [LICENSE](../LICENSE).
