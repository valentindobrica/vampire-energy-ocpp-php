<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V201\Enums;

/**
 * Values of the RequestStartStopStatus field of a value in RequestStartTransactionResponse , RequestStopTransactionResponse.
 */
enum RequestStartStopStatus: string
{
    case Accepted = 'Accepted';
    case Rejected = 'Rejected';
}
