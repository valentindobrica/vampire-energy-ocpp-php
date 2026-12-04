<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V16\CallResults;

use VampireEnergy\Ocpp\Messages\CallResult;
use VampireEnergy\Ocpp\V16\Enums\RemoteStartStopStatus;

class RemoteStartTransaction extends CallResult
{
    public RemoteStartStopStatus $status;

    public function __construct(string $uniqueId, RemoteStartStopStatus $status)
    {
        parent::__construct($uniqueId);

        $this->status = $status;
    }
}
