<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V21\Datatypes;

use VampireEnergy\Ocpp\Datatype;

class PriceRuleType extends Datatype
{
    /**
     * The duration of the parking fee period (in seconds).
     * When the time enters into a ParkingFeePeriod, the ParkingFee will apply to the session. .
     */
    public ?int $parkingFeePeriod = null;

    /**
     * Number of grams of CO2 per kWh.
     */
    public ?int $carbonDioxideEmission = null;

    /**
     * Percentage of the power that is created by renewable resources.
     */
    public ?int $renewableGenerationPercentage = null;

    /**
     * Part of ISO 15118-20 price schedule.
     */
    public RationalNumberType $energyFee;

    /**
     * Part of ISO 15118-20 price schedule.
     */
    public ?RationalNumberType $parkingFee = null;

    /**
     * Part of ISO 15118-20 price schedule.
     */
    public RationalNumberType $powerRangeStart;

    /**
     * This class does not get 'AdditionalProperties = false' in the schema generation, so it can be extended with arbitrary JSON properties to allow adding custom data.
     */
    public ?object $customData = null;

    public function __construct(
        RationalNumberType $energyFee,
        RationalNumberType $powerRangeStart,
        ?int $parkingFeePeriod = null,
        ?int $carbonDioxideEmission = null,
        ?int $renewableGenerationPercentage = null,
        ?RationalNumberType $parkingFee = null,
        ?object $customData = null,
    ) {
        $this->parkingFeePeriod = $parkingFeePeriod;
        $this->carbonDioxideEmission = $carbonDioxideEmission;
        $this->renewableGenerationPercentage = $renewableGenerationPercentage;
        $this->energyFee = $energyFee;
        $this->parkingFee = $parkingFee;
        $this->powerRangeStart = $powerRangeStart;
        $this->customData = $customData;
    }
}
