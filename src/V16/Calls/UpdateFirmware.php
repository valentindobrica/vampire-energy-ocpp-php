<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V16\Calls;

use VampireEnergy\Ocpp\Messages\Call;

class UpdateFirmware extends Call
{
    public string $location;

    public ?int $retries = null;

    public string $retrieveDate;

    public ?int $retryInterval = null;

    public function __construct(
        string $location,
        string $retrieveDate,
        ?int $retries = null,
        ?int $retryInterval = null,
        ?string $uniqueId = null,
    ) {
        parent::__construct($uniqueId);

        $this->location = $location;
        $this->retries = $retries;
        $this->retrieveDate = $retrieveDate;
        $this->retryInterval = $retryInterval;
    }
}
