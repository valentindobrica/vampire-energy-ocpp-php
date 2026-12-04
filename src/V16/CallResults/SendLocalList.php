<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V16\CallResults;

use VampireEnergy\Ocpp\Messages\CallResult;
use VampireEnergy\Ocpp\V16\Enums\UpdateStatus;

class SendLocalList extends CallResult
{
    public UpdateStatus $status;

    public function __construct(string $uniqueId, UpdateStatus $status)
    {
        parent::__construct($uniqueId);

        $this->status = $status;
    }
}
