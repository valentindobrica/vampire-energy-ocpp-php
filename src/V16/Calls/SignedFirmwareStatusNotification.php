<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V16\Calls;

use VampireEnergy\Ocpp\Messages\Call;
use VampireEnergy\Ocpp\V16\Enums\FirmwareStatus;

class SignedFirmwareStatusNotification extends Call
{
    public FirmwareStatus $status;

    public ?int $requestId = null;

    public function __construct(FirmwareStatus $status, ?int $requestId = null, ?string $uniqueId = null)
    {
        parent::__construct($uniqueId);

        $this->status = $status;
        $this->requestId = $requestId;
    }
}
