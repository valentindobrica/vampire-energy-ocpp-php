<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V21\Enums;

/**
 * Values of the GetDisplayMessagesStatus field of a value in GetDisplayMessagesResponse.
 */
enum GetDisplayMessagesStatus: string
{
    case Accepted = 'Accepted';
    case Unknown = 'Unknown';
}
