<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V16\CallResults;

use VampireEnergy\Ocpp\Messages\CallResult;
use VampireEnergy\Ocpp\V16\Enums\UpdateFirmwareStatus;

class SignedUpdateFirmware extends CallResult
{
    public UpdateFirmwareStatus $status;

    public function __construct(string $uniqueId, UpdateFirmwareStatus $status)
    {
        parent::__construct($uniqueId);

        $this->status = $status;
    }
}
