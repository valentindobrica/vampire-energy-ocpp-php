<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V16\Enums;

/**
 * Values of the Location field of a value in MeterValues , StopTransaction.
 */
enum Location: string
{
    case Cable = 'Cable';
    case EV = 'EV';
    case Inlet = 'Inlet';
    case Outlet = 'Outlet';
    case Body = 'Body';
}
