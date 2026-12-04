<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V21\Enums;

/**
 * Values of the TariffCost field of a value in TransactionEventRequest.
 */
enum TariffCost: string
{
    case NormalCost = 'NormalCost';
    case MinCost = 'MinCost';
    case MaxCost = 'MaxCost';
}
