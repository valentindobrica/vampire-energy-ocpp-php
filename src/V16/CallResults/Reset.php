<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V16\CallResults;

use VampireEnergy\Ocpp\Messages\CallResult;
use VampireEnergy\Ocpp\V16\Enums\ResetStatus;

class Reset extends CallResult
{
    public ResetStatus $status;

    public function __construct(string $uniqueId, ResetStatus $status)
    {
        parent::__construct($uniqueId);

        $this->status = $status;
    }
}
