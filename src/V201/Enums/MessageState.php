<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V201\Enums;

/**
 * Values of the MessageState field of a value in GetDisplayMessagesRequest , NotifyDisplayMessagesRequest , SetDisplayMessageRequest.
 */
enum MessageState: string
{
    case Charging = 'Charging';
    case Faulted = 'Faulted';
    case Idle = 'Idle';
    case Unavailable = 'Unavailable';
}
