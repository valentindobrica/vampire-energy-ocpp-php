<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V201\Enums;

/**
 * Values of the ResetStatus field of a value in ResetResponse.
 */
enum ResetStatus: string
{
    case Accepted = 'Accepted';
    case Rejected = 'Rejected';
    case Scheduled = 'Scheduled';
}
