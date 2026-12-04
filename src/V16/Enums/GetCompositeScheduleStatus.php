<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V16\Enums;

/**
 * Values of the GetCompositeScheduleStatus field of a value in GetCompositeScheduleResponse.
 */
enum GetCompositeScheduleStatus: string
{
    case Accepted = 'Accepted';
    case Rejected = 'Rejected';
}
