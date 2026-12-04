<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V21\Calls;

use VampireEnergy\Ocpp\Messages\Call;
use VampireEnergy\Ocpp\V21\Datatypes\StatusInfoType;
use VampireEnergy\Ocpp\V21\Enums\FirmwareStatus;

class FirmwareStatusNotification extends Call
{
    /**
     * This contains the progress status of the firmware installation.
     */
    public FirmwareStatus $status;

    /**
     * The request id that was provided in the
     * UpdateFirmwareRequest that started this firmware update.
     * This field is mandatory, unless the message was triggered by a TriggerMessageRequest AND there is no firmware update ongoing.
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
        FirmwareStatus $status,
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
