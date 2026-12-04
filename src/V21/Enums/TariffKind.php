<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V21\Enums;

/**
 * Values of the TariffKind field of a value in GetTariffsResponse.
 */
enum TariffKind: string
{
    case DefaultTariff = 'DefaultTariff';
    case DriverTariff = 'DriverTariff';
}
