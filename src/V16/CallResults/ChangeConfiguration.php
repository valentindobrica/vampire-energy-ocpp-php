<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V16\CallResults;

use VampireEnergy\Ocpp\Messages\CallResult;
use VampireEnergy\Ocpp\V16\Enums\ConfigurationStatus;

class ChangeConfiguration extends CallResult
{
    public ConfigurationStatus $status;

    public function __construct(string $uniqueId, ConfigurationStatus $status)
    {
        parent::__construct($uniqueId);

        $this->status = $status;
    }
}
