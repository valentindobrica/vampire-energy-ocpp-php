<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V21\Enums;

/**
 * Values of the ControlMode field of a value in NotifyEVChargingNeedsRequest.
 */
enum ControlMode: string
{
    case ScheduledControl = 'ScheduledControl';
    case DynamicControl = 'DynamicControl';
}
