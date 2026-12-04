<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V16\CallResults;

use VampireEnergy\Ocpp\Messages\CallResult;
use VampireEnergy\Ocpp\V16\Enums\ClearChargingProfileStatus;

class ClearChargingProfile extends CallResult
{
    public ClearChargingProfileStatus $status;

    public function __construct(string $uniqueId, ClearChargingProfileStatus $status)
    {
        parent::__construct($uniqueId);

        $this->status = $status;
    }
}
