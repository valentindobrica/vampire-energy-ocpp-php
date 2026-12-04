<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V201\Enums;

/**
 * Values of the SetNetworkProfileStatus field of a value in SetNetworkProfileResponse.
 */
enum SetNetworkProfileStatus: string
{
    case Accepted = 'Accepted';
    case Rejected = 'Rejected';
    case Failed = 'Failed';
}
