<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V16\CallResults;

use VampireEnergy\Ocpp\Messages\CallResult;
use VampireEnergy\Ocpp\V16\Enums\AvailabilityStatus;

class ChangeAvailability extends CallResult
{
    public AvailabilityStatus $status;

    public function __construct(string $uniqueId, AvailabilityStatus $status)
    {
        parent::__construct($uniqueId);

        $this->status = $status;
    }
}
