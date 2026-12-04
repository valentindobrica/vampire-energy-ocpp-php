<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V201\Enums;

/**
 * Values of the APNAuthentication field of a value in SetNetworkProfileRequest.
 */
enum APNAuthentication: string
{
    case CHAP = 'CHAP';
    case NONE = 'NONE';
    case PAP = 'PAP';
    case AUTO = 'AUTO';
}
