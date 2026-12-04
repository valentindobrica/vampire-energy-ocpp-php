<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V201\Enums;

/**
 * Values of the EventNotification field of a value in NotifyEventRequest.
 */
enum EventNotification: string
{
    case HardWiredNotification = 'HardWiredNotification';
    case HardWiredMonitor = 'HardWiredMonitor';
    case PreconfiguredMonitor = 'PreconfiguredMonitor';
    case CustomMonitor = 'CustomMonitor';
}
