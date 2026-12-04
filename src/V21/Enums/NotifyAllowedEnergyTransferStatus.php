<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V21\Enums;

/**
 * Values of the NotifyAllowedEnergyTransferStatus field of a value in NotifyAllowedEnergyTransferResponse.
 */
enum NotifyAllowedEnergyTransferStatus: string
{
    case Accepted = 'Accepted';
    case Rejected = 'Rejected';
}
