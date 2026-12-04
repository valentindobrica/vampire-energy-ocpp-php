<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V201\Enums;

/**
 * Values of the UnlockStatus field of a value in UnlockConnectorResponse.
 */
enum UnlockStatus: string
{
    case Unlocked = 'Unlocked';
    case UnlockFailed = 'UnlockFailed';
    case OngoingAuthorizedTransaction = 'OngoingAuthorizedTransaction';
    case UnknownConnector = 'UnknownConnector';
}
