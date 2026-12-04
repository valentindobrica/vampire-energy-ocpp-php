<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V16\Calls;

use VampireEnergy\Ocpp\Messages\Call;

class CancelReservation extends Call
{
    public int $reservationId;

    public function __construct(int $reservationId, ?string $uniqueId = null)
    {
        parent::__construct($uniqueId);

        $this->reservationId = $reservationId;
    }
}
