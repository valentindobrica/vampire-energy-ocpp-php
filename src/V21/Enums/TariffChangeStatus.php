<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V21\Enums;

/**
 * Values of the TariffChangeStatus field of a value in ChangeTransactionTariffResponse.
 */
enum TariffChangeStatus: string
{
    case Accepted = 'Accepted';
    case Rejected = 'Rejected';
    case TooManyElements = 'TooManyElements';
    case ConditionNotSupported = 'ConditionNotSupported';
    case TxNotFound = 'TxNotFound';
    case NoCurrencyChange = 'NoCurrencyChange';
}
