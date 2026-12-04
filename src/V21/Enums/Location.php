<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V21\Enums;

/**
 * Values of the Location field of a value in MeterValuesRequest , TransactionEventRequest.
 */
enum Location: string
{
    case Body = 'Body';
    case Cable = 'Cable';
    case EV = 'EV';
    case Inlet = 'Inlet';
    case Outlet = 'Outlet';
    case Upstream = 'Upstream';
}
