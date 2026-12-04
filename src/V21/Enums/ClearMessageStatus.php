<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V21\Enums;

/**
 * Values of the ClearMessageStatus field of a value in ClearDisplayMessageResponse.
 */
enum ClearMessageStatus: string
{
    case Accepted = 'Accepted';
    case Unknown = 'Unknown';
    case Rejected = 'Rejected';
}
