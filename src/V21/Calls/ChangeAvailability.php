<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V21\Calls;

use VampireEnergy\Ocpp\Messages\Call;
use VampireEnergy\Ocpp\V21\Datatypes\EVSEType;
use VampireEnergy\Ocpp\V21\Enums\OperationalStatus;

class ChangeAvailability extends Call
{
    /**
     * Electric Vehicle Supply Equipment
     */
    public ?EVSEType $evse = null;

    /**
     * This contains the type of availability change that the Charging Station should perform.
     */
    public OperationalStatus $operationalStatus;

    /**
     * This class does not get 'AdditionalProperties = false' in the schema generation, so it can be extended with arbitrary JSON properties to allow adding custom data.
     */
    public ?object $customData = null;

    public function __construct(
        OperationalStatus $operationalStatus,
        ?EVSEType $evse = null,
        ?object $customData = null,
        ?string $uniqueId = null,
    ) {
        parent::__construct($uniqueId);

        $this->evse = $evse;
        $this->operationalStatus = $operationalStatus;
        $this->customData = $customData;
    }
}
