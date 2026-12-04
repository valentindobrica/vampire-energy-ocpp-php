<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V16\CallResults;

use VampireEnergy\Ocpp\Messages\CallResult;
use VampireEnergy\Ocpp\V16\Enums\RegistrationStatus;

class BootNotification extends CallResult
{
    public RegistrationStatus $status;

    public string $currentTime;

    public int $interval;

    public function __construct(string $uniqueId, RegistrationStatus $status, string $currentTime, int $interval)
    {
        parent::__construct($uniqueId);

        $this->status = $status;
        $this->currentTime = $currentTime;
        $this->interval = $interval;
    }
}
