<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V201\Enums;

/**
 * Values of the MessagePriority field of a value in GetDisplayMessagesRequest , NotifyDisplayMessagesRequest , SetDisplayMessageRequest.
 */
enum MessagePriority: string
{
    case AlwaysFront = 'AlwaysFront';
    case InFront = 'InFront';
    case NormalCycle = 'NormalCycle';
}
