<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V16\Enums;

/**
 * Values of the RemoteStartStopStatus field of a value in RemoteStartTransactionResponse , RemoteStopTransactionResponse.
 */
enum RemoteStartStopStatus: string
{
    case Accepted = 'Accepted';
    case Rejected = 'Rejected';
}
