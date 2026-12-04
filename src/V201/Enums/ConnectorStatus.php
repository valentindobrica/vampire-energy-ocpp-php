<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V201\Enums;

/**
 * Values of the ConnectorStatus field of a value in StatusNotificationRequest.
 */
enum ConnectorStatus: string
{
    case Available = 'Available';
    case Occupied = 'Occupied';
    case Reserved = 'Reserved';
    case Unavailable = 'Unavailable';
    case Faulted = 'Faulted';
}
