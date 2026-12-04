<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V201\Calls;

use VampireEnergy\Ocpp\Messages\Call;
use VampireEnergy\Ocpp\V201\Enums\ChargingRateUnit;

class GetCompositeSchedule extends Call
{
    /**
     * This class does not get 'AdditionalProperties = false' in the schema generation, so it can be extended with arbitrary JSON properties to allow adding custom data.
     */
    public ?object $customData = null;

    /**
     * Length of the requested schedule in seconds.
     */
    public int $duration;

    /**
     * Can be used to force a power or current profile.
     */
    public ?ChargingRateUnit $chargingRateUnit = null;

    /**
     * The ID of the EVSE for which the schedule is requested. When evseid=0, the Charging Station will calculate the expected consumption for the grid connection.
     */
    public int $evseId;

    public function __construct(
        int $duration,
        int $evseId,
        ?object $customData = null,
        ?ChargingRateUnit $chargingRateUnit = null,
        ?string $uniqueId = null,
    ) {
        parent::__construct($uniqueId);

        $this->customData = $customData;
        $this->duration = $duration;
        $this->chargingRateUnit = $chargingRateUnit;
        $this->evseId = $evseId;
    }
}
