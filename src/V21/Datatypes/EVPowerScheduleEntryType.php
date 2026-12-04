<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V21\Datatypes;

use VampireEnergy\Ocpp\Datatype;

class EVPowerScheduleEntryType extends Datatype
{
    /**
     * The duration of this entry.
     */
    public int $duration;

    /**
     * Defines maximum amount of power for the duration of this EVPowerScheduleEntry to be discharged from the EV battery through EVSE power outlet. Negative values are used for discharging.
     */
    public float $power;

    /**
     * This class does not get 'AdditionalProperties = false' in the schema generation, so it can be extended with arbitrary JSON properties to allow adding custom data.
     */
    public ?object $customData = null;

    public function __construct(int $duration, float $power, ?object $customData = null)
    {
        $this->duration = $duration;
        $this->power = $power;
        $this->customData = $customData;
    }
}
