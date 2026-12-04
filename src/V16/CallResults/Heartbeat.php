<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V16\CallResults;

use VampireEnergy\Ocpp\Messages\CallResult;

class Heartbeat extends CallResult
{
    public string $currentTime;

    public function __construct(string $uniqueId, string $currentTime)
    {
        parent::__construct($uniqueId);

        $this->currentTime = $currentTime;
    }
}
