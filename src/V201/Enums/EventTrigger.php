<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V201\Enums;

/**
 * Values of the EventTrigger field of a value in NotifyEventRequest.
 */
enum EventTrigger: string
{
    case Alerting = 'Alerting';
    case Delta = 'Delta';
    case Periodic = 'Periodic';
}
