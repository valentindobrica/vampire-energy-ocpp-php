<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V16\CallResults;

use VampireEnergy\Ocpp\Messages\CallResult;
use VampireEnergy\Ocpp\V16\Enums\ChargingProfileStatus;

class SetChargingProfile extends CallResult
{
    public ChargingProfileStatus $status;

    public function __construct(string $uniqueId, ChargingProfileStatus $status)
    {
        parent::__construct($uniqueId);

        $this->status = $status;
    }
}
