<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V16\CallResults;

use VampireEnergy\Ocpp\Messages\CallResult;
use VampireEnergy\Ocpp\V16\Enums\ReservationStatus;

class ReserveNow extends CallResult
{
    public ReservationStatus $status;

    public function __construct(string $uniqueId, ReservationStatus $status)
    {
        parent::__construct($uniqueId);

        $this->status = $status;
    }
}
