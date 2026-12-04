<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V201\Calls;

use VampireEnergy\Ocpp\Messages\Call;
use VampireEnergy\Ocpp\V201\Datatypes\LogParametersType;
use VampireEnergy\Ocpp\V201\Enums\Log;

class GetLog extends Call
{
    /**
     * This class does not get 'AdditionalProperties = false' in the schema generation, so it can be extended with arbitrary JSON properties to allow adding custom data.
     */
    public ?object $customData = null;

    /**
     * Log
     * urn:x-enexis:ecdm:uid:2:233373
     * Generic class for the configuration of logging entries.
     */
    public LogParametersType $log;

    /**
     * This contains the type of log file that the Charging Station
     * should send.
     */
    public Log $logType;

    /**
     * The Id of this request
     */
    public int $requestId;

    /**
     * This specifies how many times the Charging Station must try to upload the log before giving up. If this field is not present, it is left to Charging Station to decide how many times it wants to retry.
     */
    public ?int $retries = null;

    /**
     * The interval in seconds after which a retry may be attempted. If this field is not present, it is left to Charging Station to decide how long to wait between attempts.
     */
    public ?int $retryInterval = null;

    public function __construct(
        LogParametersType $log,
        Log $logType,
        int $requestId,
        ?object $customData = null,
        ?int $retries = null,
        ?int $retryInterval = null,
        ?string $uniqueId = null,
    ) {
        parent::__construct($uniqueId);

        $this->customData = $customData;
        $this->log = $log;
        $this->logType = $logType;
        $this->requestId = $requestId;
        $this->retries = $retries;
        $this->retryInterval = $retryInterval;
    }
}
