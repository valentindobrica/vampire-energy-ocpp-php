<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V16\CallResults;

use VampireEnergy\Ocpp\Messages\CallResult;
use VampireEnergy\Ocpp\V16\Enums\TriggerMessageStatus;

class ExtendedTriggerMessage extends CallResult
{
    public TriggerMessageStatus $status;

    public function __construct(string $uniqueId, TriggerMessageStatus $status)
    {
        parent::__construct($uniqueId);

        $this->status = $status;
    }
}
