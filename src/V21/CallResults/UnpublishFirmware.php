<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V21\CallResults;

use VampireEnergy\Ocpp\Messages\CallResult;
use VampireEnergy\Ocpp\V21\Enums\UnpublishFirmwareStatus;

class UnpublishFirmware extends CallResult
{
    /**
     * Indicates whether the Local Controller succeeded in unpublishing the firmware.
     */
    public UnpublishFirmwareStatus $status;

    /**
     * This class does not get 'AdditionalProperties = false' in the schema generation, so it can be extended with arbitrary JSON properties to allow adding custom data.
     */
    public ?object $customData = null;

    public function __construct(string $uniqueId, UnpublishFirmwareStatus $status, ?object $customData = null)
    {
        parent::__construct($uniqueId);

        $this->status = $status;
        $this->customData = $customData;
    }
}
