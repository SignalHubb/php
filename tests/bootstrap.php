<?php

declare(strict_types=1);

$autoload = __DIR__ . '/../vendor/autoload.php';

if (is_file($autoload)) {
    require $autoload;

    return;
}

require_once __DIR__ . '/../src/HttpTransportInterface.php';
require_once __DIR__ . '/../src/HttpTransportResponse.php';
require_once __DIR__ . '/../src/SignalHubException.php';
require_once __DIR__ . '/../src/StreamHttpTransport.php';
require_once __DIR__ . '/../src/Message.php';
require_once __DIR__ . '/../src/MessageResult.php';
require_once __DIR__ . '/../src/MessagePriority.php';
require_once __DIR__ . '/../src/MessageLevel.php';
require_once __DIR__ . '/../src/Client.php';
require_once __DIR__ . '/Support/FakeTransport.php';
