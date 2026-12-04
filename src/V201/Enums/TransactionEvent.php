<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V201\Enums;

/**
 * Values of the TransactionEvent field of a value in TransactionEventRequest.
 */
enum TransactionEvent: string
{
    case Ended = 'Ended';
    case Started = 'Started';
    case Updated = 'Updated';
}
