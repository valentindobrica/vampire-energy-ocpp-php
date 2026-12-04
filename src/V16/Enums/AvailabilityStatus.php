<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V16\Enums;

/**
 * Values of the AvailabilityStatus field of a value in ChangeAvailabilityResponse.
 */
enum AvailabilityStatus: string
{
    case Accepted = 'Accepted';
    case Rejected = 'Rejected';
    case Scheduled = 'Scheduled';
}
