<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V201\CallResults;

use VampireEnergy\Ocpp\Messages\CallResult;
use VampireEnergy\Ocpp\V201\Datatypes\StatusInfoType;
use VampireEnergy\Ocpp\V201\Enums\GenericStatus;

class NotifyEVChargingSchedule extends CallResult
{
    /**
     * This class does not get 'AdditionalProperties = false' in the schema generation, so it can be extended with arbitrary JSON properties to allow adding custom data.
     */
    public ?object $customData = null;

    /**
     * Returns whether the CSMS has been able to process the message successfully. It does not imply any approval of the charging schedule.
     */
    public GenericStatus $status;

    /**
     * Element providing more information about the status.
     */
    public ?StatusInfoType $statusInfo = null;

    public function __construct(
        string $uniqueId,
        GenericStatus $status,
        ?object $customData = null,
        ?StatusInfoType $statusInfo = null,
    ) {
        parent::__construct($uniqueId);

        $this->customData = $customData;
        $this->status = $status;
        $this->statusInfo = $statusInfo;
    }
}
