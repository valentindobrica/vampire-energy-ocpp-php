<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V16\Calls;

use VampireEnergy\Ocpp\Messages\Call;
use VampireEnergy\Ocpp\V16\Enums\FirmwareStatus;

class FirmwareStatusNotification extends Call
{
    public FirmwareStatus $status;

    public function __construct(FirmwareStatus $status, ?string $uniqueId = null)
    {
        parent::__construct($uniqueId);

        $this->status = $status;
    }
}
