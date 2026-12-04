<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V21\Enums;

/**
 * Values of the EventNotification field of a value in NotifyEventRequest , NotifyMonitoringReportRequest.
 */
enum EventNotification: string
{
    case HardWiredNotification = 'HardWiredNotification';
    case HardWiredMonitor = 'HardWiredMonitor';
    case PreconfiguredMonitor = 'PreconfiguredMonitor';
    case CustomMonitor = 'CustomMonitor';
}
