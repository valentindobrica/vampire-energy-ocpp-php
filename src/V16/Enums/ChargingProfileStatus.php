<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V16\Enums;

/**
 * Values of the ChargingProfileStatus field of a value in SetChargingProfileResponse.
 */
enum ChargingProfileStatus: string
{
    case Accepted = 'Accepted';
    case Rejected = 'Rejected';
    case NotSupported = 'NotSupported';
}
