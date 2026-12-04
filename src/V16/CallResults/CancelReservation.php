<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V16\CallResults;

use VampireEnergy\Ocpp\Messages\CallResult;
use VampireEnergy\Ocpp\V16\Enums\CancelReservationStatus;

class CancelReservation extends CallResult
{
    public CancelReservationStatus $status;

    public function __construct(string $uniqueId, CancelReservationStatus $status)
    {
        parent::__construct($uniqueId);

        $this->status = $status;
    }
}
