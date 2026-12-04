<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V16\Calls;

use VampireEnergy\Ocpp\Messages\Call;
use VampireEnergy\Ocpp\V16\Datatypes\LogParametersType;
use VampireEnergy\Ocpp\V16\Enums\Log;

class GetLog extends Call
{
    public LogParametersType $log;

    public Log $logType;

    public int $requestId;

    public ?int $retries = null;

    public ?int $retryInterval = null;

    public function __construct(
        LogParametersType $log,
        Log $logType,
        int $requestId,
        ?int $retries = null,
        ?int $retryInterval = null,
        ?string $uniqueId = null,
    ) {
        parent::__construct($uniqueId);

        $this->log = $log;
        $this->logType = $logType;
        $this->requestId = $requestId;
        $this->retries = $retries;
        $this->retryInterval = $retryInterval;
    }
}
