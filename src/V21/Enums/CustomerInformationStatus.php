<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V21\Enums;

/**
 * Values of the CustomerInformationStatus field of a value in CustomerInformationResponse.
 */
enum CustomerInformationStatus: string
{
    case Accepted = 'Accepted';
    case Rejected = 'Rejected';
    case Invalid = 'Invalid';
}
