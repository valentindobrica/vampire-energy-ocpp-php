<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V16\CallResults;

use VampireEnergy\Ocpp\Messages\CallResult;
use VampireEnergy\Ocpp\V16\Enums\UnlockStatus;

class UnlockConnector extends CallResult
{
    public UnlockStatus $status;

    public function __construct(string $uniqueId, UnlockStatus $status)
    {
        parent::__construct($uniqueId);

        $this->status = $status;
    }
}
