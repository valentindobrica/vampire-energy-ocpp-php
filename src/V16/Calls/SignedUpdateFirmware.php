<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V16\Calls;

use VampireEnergy\Ocpp\Messages\Call;
use VampireEnergy\Ocpp\V16\Datatypes\FirmwareType;

class SignedUpdateFirmware extends Call
{
    public ?int $retries = null;

    public ?int $retryInterval = null;

    public int $requestId;

    public FirmwareType $firmware;

    public function __construct(
        int $requestId,
        FirmwareType $firmware,
        ?int $retries = null,
        ?int $retryInterval = null,
        ?string $uniqueId = null,
    ) {
        parent::__construct($uniqueId);

        $this->retries = $retries;
        $this->retryInterval = $retryInterval;
        $this->requestId = $requestId;
        $this->firmware = $firmware;
    }
}
