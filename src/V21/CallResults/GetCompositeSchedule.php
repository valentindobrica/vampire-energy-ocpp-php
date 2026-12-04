<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V21\CallResults;

use VampireEnergy\Ocpp\Messages\CallResult;
use VampireEnergy\Ocpp\V21\Datatypes\CompositeScheduleType;
use VampireEnergy\Ocpp\V21\Datatypes\StatusInfoType;
use VampireEnergy\Ocpp\V21\Enums\GenericStatus;

class GetCompositeSchedule extends CallResult
{
    /**
     * The Charging Station will indicate if it was
     * able to process the request
     */
    public GenericStatus $status;

    /**
     * Element providing more information about the status.
     */
    public ?StatusInfoType $statusInfo = null;

    public ?CompositeScheduleType $schedule = null;

    /**
     * This class does not get 'AdditionalProperties = false' in the schema generation, so it can be extended with arbitrary JSON properties to allow adding custom data.
     */
    public ?object $customData = null;

    public function __construct(
        string $uniqueId,
        GenericStatus $status,
        ?StatusInfoType $statusInfo = null,
        ?CompositeScheduleType $schedule = null,
        ?object $customData = null,
    ) {
        parent::__construct($uniqueId);

        $this->status = $status;
        $this->statusInfo = $statusInfo;
        $this->schedule = $schedule;
        $this->customData = $customData;
    }
}
