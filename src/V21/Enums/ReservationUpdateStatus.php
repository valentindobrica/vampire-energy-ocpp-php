<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V21\Enums;

/**
 * Values of the ReservationUpdateStatus field of a value in ReservationStatusUpdateRequest.
 */
enum ReservationUpdateStatus: string
{
    case Expired = 'Expired';
    case Removed = 'Removed';
    case NoTransaction = 'NoTransaction';
}
