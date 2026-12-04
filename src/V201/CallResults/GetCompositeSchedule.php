<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V201\CallResults;

use VampireEnergy\Ocpp\Messages\CallResult;
use VampireEnergy\Ocpp\V201\Datatypes\CompositeScheduleType;
use VampireEnergy\Ocpp\V201\Datatypes\StatusInfoType;
use VampireEnergy\Ocpp\V201\Enums\GenericStatus;

class GetCompositeSchedule extends CallResult
{
    /**
     * This class does not get 'AdditionalProperties = false' in the schema generation, so it can be extended with arbitrary JSON properties to allow adding custom data.
     */
    public ?object $customData = null;

    /**
     * The Charging Station will indicate if it was
     * able to process the request
     */
    public GenericStatus $status;

    /**
     * Element providing more information about the status.
     */
    public ?StatusInfoType $statusInfo = null;

    /**
     * Composite_ Schedule
     * urn:x-oca:ocpp:uid:2:233362
     */
    public ?CompositeScheduleType $schedule = null;

    public function __construct(
        string $uniqueId,
        GenericStatus $status,
        ?object $customData = null,
        ?StatusInfoType $statusInfo = null,
        ?CompositeScheduleType $schedule = null,
    ) {
        parent::__construct($uniqueId);

        $this->customData = $customData;
        $this->status = $status;
        $this->statusInfo = $statusInfo;
        $this->schedule = $schedule;
    }
}
