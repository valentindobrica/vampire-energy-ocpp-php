<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V21\Enums;

/**
 * Values of the BatterySwapEvent field of a value in BatterySwapRequest.
 */
enum BatterySwapEvent: string
{
    case BatteryIn = 'BatteryIn';
    case BatteryOut = 'BatteryOut';
    case BatteryOutTimeout = 'BatteryOutTimeout';
}
