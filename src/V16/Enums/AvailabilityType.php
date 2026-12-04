<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V16\Enums;

/**
 * Values of the AvailabilityType field of a value in ChangeAvailability.
 */
enum AvailabilityType: string
{
    case Inoperative = 'Inoperative';
    case Operative = 'Operative';
}
