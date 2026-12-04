<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V16\Enums;

/**
 * Values of the RegistrationStatus field of a value in BootNotificationResponse.
 */
enum RegistrationStatus: string
{
    case Accepted = 'Accepted';
    case Pending = 'Pending';
    case Rejected = 'Rejected';
}
