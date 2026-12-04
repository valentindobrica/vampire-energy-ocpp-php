<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V201\Calls;

use VampireEnergy\Ocpp\Messages\Call;
use VampireEnergy\Ocpp\V201\Datatypes\EVSEType;
use VampireEnergy\Ocpp\V201\Enums\OperationalStatus;

class ChangeAvailability extends Call
{
    /**
     * This class does not get 'AdditionalProperties = false' in the schema generation, so it can be extended with arbitrary JSON properties to allow adding custom data.
     */
    public ?object $customData = null;

    /**
     * EVSE
     * urn:x-oca:ocpp:uid:2:233123
     * Electric Vehicle Supply Equipment
     */
    public ?EVSEType $evse = null;

    /**
     * This contains the type of availability change that the Charging Station should perform.
     */
    public OperationalStatus $operationalStatus;

    public function __construct(
        OperationalStatus $operationalStatus,
        ?object $customData = null,
        ?EVSEType $evse = null,
        ?string $uniqueId = null,
    ) {
        parent::__construct($uniqueId);

        $this->customData = $customData;
        $this->evse = $evse;
        $this->operationalStatus = $operationalStatus;
    }
}
