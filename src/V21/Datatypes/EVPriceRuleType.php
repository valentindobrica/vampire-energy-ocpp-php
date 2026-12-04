<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V21\Datatypes;

use VampireEnergy\Ocpp\Datatype;

class EVPriceRuleType extends Datatype
{
    /**
     * Cost per kWh.
     */
    public float $energyFee;

    /**
     * The EnergyFee applies between this value and the value of the PowerRangeStart of the subsequent EVPriceRule. If the power is below this value, the EnergyFee of the previous EVPriceRule applies. Negative values are used for discharging.
     */
    public float $powerRangeStart;

    /**
     * This class does not get 'AdditionalProperties = false' in the schema generation, so it can be extended with arbitrary JSON properties to allow adding custom data.
     */
    public ?object $customData = null;

    public function __construct(float $energyFee, float $powerRangeStart, ?object $customData = null)
    {
        $this->energyFee = $energyFee;
        $this->powerRangeStart = $powerRangeStart;
        $this->customData = $customData;
    }
}
