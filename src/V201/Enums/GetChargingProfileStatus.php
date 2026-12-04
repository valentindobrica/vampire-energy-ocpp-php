<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V201\Enums;

/**
 * Values of the GetChargingProfileStatus field of a value in GetChargingProfilesResponse.
 */
enum GetChargingProfileStatus: string
{
    case Accepted = 'Accepted';
    case NoProfiles = 'NoProfiles';
}
