<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V21\Enums;

/**
 * Values of the DisplayMessageStatus field of a value in SetDisplayMessageResponse.
 */
enum DisplayMessageStatus: string
{
    case Accepted = 'Accepted';
    case NotSupportedMessageFormat = 'NotSupportedMessageFormat';
    case Rejected = 'Rejected';
    case NotSupportedPriority = 'NotSupportedPriority';
    case NotSupportedState = 'NotSupportedState';
    case UnknownTransaction = 'UnknownTransaction';
    case LanguageNotSupported = 'LanguageNotSupported';
}
