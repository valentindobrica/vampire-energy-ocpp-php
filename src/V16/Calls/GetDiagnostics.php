<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V16\Calls;

use VampireEnergy\Ocpp\Messages\Call;

class GetDiagnostics extends Call
{
    public string $location;

    public ?int $retries = null;

    public ?int $retryInterval = null;

    public ?string $startTime = null;

    public ?string $stopTime = null;

    public function __construct(
        string $location,
        ?int $retries = null,
        ?int $retryInterval = null,
        ?string $startTime = null,
        ?string $stopTime = null,
        ?string $uniqueId = null,
    ) {
        parent::__construct($uniqueId);

        $this->location = $location;
        $this->retries = $retries;
        $this->retryInterval = $retryInterval;
        $this->startTime = $startTime;
        $this->stopTime = $stopTime;
    }
}
