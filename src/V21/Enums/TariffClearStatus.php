<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V21\Enums;

/**
 * Values of the TariffClearStatus field of a value in ClearTariffsResponse.
 */
enum TariffClearStatus: string
{
    case Accepted = 'Accepted';
    case Rejected = 'Rejected';
    case NoTariff = 'NoTariff';
}
