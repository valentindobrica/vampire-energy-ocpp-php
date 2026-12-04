<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V16\CallResults;

use VampireEnergy\Ocpp\Messages\CallResult;
use VampireEnergy\Ocpp\V16\Enums\LogStatus;

class GetLog extends CallResult
{
    public LogStatus $status;

    public ?string $filename = null;

    public function __construct(string $uniqueId, LogStatus $status, ?string $filename = null)
    {
        parent::__construct($uniqueId);

        $this->status = $status;
        $this->filename = $filename;
    }
}
