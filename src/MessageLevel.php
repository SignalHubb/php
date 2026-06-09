<?php

declare(strict_types=1);

namespace SignalHub;

enum MessageLevel: string
{
    case Verbose = 'verbose';
    case Info = 'info';
    case Notice = 'notice';
    case Success = 'success';
    case Warning = 'warning';
    case Error = 'error';
    case Critical = 'critical';
}
