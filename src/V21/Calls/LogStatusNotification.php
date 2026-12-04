<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V21\Calls;

use VampireEnergy\Ocpp\Messages\Call;
use VampireEnergy\Ocpp\V21\Datatypes\StatusInfoType;
use VampireEnergy\Ocpp\V21\Enums\UploadLogStatus;

class LogStatusNotification extends Call
{
    /**
     * This contains the status of the log upload.
     */
    public UploadLogStatus $status;

    /**
     * The request id that was provided in GetLogRequest that started this log upload. This field is mandatory,
     * unless the message was triggered by a TriggerMessageRequest AND there is no log upload ongoing.
     */
    public ?int $requestId = null;

    /**
     * Element providing more information about the status.
     */
    public ?StatusInfoType $statusInfo = null;

    /**
     * This class does not get 'AdditionalProperties = false' in the schema generation, so it can be extended with arbitrary JSON properties to allow adding custom data.
     */
    public ?object $customData = null;

    public function __construct(
        UploadLogStatus $status,
        ?int $requestId = null,
        ?StatusInfoType $statusInfo = null,
        ?object $customData = null,
        ?string $uniqueId = null,
    ) {
        parent::__construct($uniqueId);

        $this->status = $status;
        $this->requestId = $requestId;
        $this->statusInfo = $statusInfo;
        $this->customData = $customData;
    }
}
