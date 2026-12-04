<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V21\Enums;

/**
 * Values of the TariffSetStatus field of a value in SetDefaultTariffResponse.
 */
enum TariffSetStatus: string
{
    case Accepted = 'Accepted';
    case Rejected = 'Rejected';
    case TooManyElements = 'TooManyElements';
    case ConditionNotSupported = 'ConditionNotSupported';
    case DuplicateTariffId = 'DuplicateTariffId';
}
