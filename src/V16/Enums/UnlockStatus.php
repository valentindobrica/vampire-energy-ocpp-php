<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V16\Enums;

/**
 * Values of the UnlockStatus field of a value in UnlockConnectorResponse.
 */
enum UnlockStatus: string
{
    case Unlocked = 'Unlocked';
    case UnlockFailed = 'UnlockFailed';
    case NotSupported = 'NotSupported';
}
