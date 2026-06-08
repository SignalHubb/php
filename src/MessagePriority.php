<?php

declare(strict_types=1);

namespace SignalHub;

enum MessagePriority: string
{
    case Highest = 'highest';
    case Urgent = 'urgent';
    case High = 'high';
    case Normal = 'normal';
    case Medium = 'medium';
    case Low = 'low';
    case Lowest = 'lowest';
}
