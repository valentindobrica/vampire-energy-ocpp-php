<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V201\Enums;

/**
 * Values of the ClearMonitoringStatus field of a value in ClearVariableMonitoringResponse.
 */
enum ClearMonitoringStatus: string
{
    case Accepted = 'Accepted';
    case Rejected = 'Rejected';
    case NotFound = 'NotFound';
}
