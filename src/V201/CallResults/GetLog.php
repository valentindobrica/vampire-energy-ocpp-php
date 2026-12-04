<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V201\CallResults;

use VampireEnergy\Ocpp\Messages\CallResult;
use VampireEnergy\Ocpp\V201\Datatypes\StatusInfoType;
use VampireEnergy\Ocpp\V201\Enums\LogStatus;

class GetLog extends CallResult
{
    /**
     * This class does not get 'AdditionalProperties = false' in the schema generation, so it can be extended with arbitrary JSON properties to allow adding custom data.
     */
    public ?object $customData = null;

    /**
     * This field indicates whether the Charging Station was able to accept the request.
     */
    public LogStatus $status;

    /**
     * Element providing more information about the status.
     */
    public ?StatusInfoType $statusInfo = null;

    /**
     * This contains the name of the log file that will be uploaded. This field is not present when no logging information is available.
     */
    public ?string $filename = null;

    public function __construct(
        string $uniqueId,
        LogStatus $status,
        ?object $customData = null,
        ?StatusInfoType $statusInfo = null,
        ?string $filename = null,
    ) {
        parent::__construct($uniqueId);

        $this->customData = $customData;
        $this->status = $status;
        $this->statusInfo = $statusInfo;
        $this->filename = $filename;
    }
}
