<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V21\Datatypes;

use VampireEnergy\Ocpp\Datatype;
use VampireEnergy\Ocpp\V21\Enums\Location;
use VampireEnergy\Ocpp\V21\Enums\Measurand;
use VampireEnergy\Ocpp\V21\Enums\Phase;
use VampireEnergy\Ocpp\V21\Enums\ReadingContext;

class SampledValueType extends Datatype
{
    /**
     * Indicates the measured value.
     */
    public float $value;

    /**
     * Type of measurement. Default = "Energy.Active.Import.Register"
     */
    public ?Measurand $measurand = null;

    /**
     * Type of detail value: start, end or sample. Default = "Sample.Periodic"
     */
    public ?ReadingContext $context = null;

    /**
     * Indicates how the measured value is to be interpreted. For instance between L1 and neutral (L1-N) Please note that not all values of phase are applicable to all Measurands. When phase is absent, the measured value is interpreted as an overall value.
     */
    public ?Phase $phase = null;

    /**
     * Indicates where the measured value has been sampled. Default =  "Outlet"
     */
    public ?Location $location = null;

    /**
     * Represent a signed version of the meter value.
     */
    public ?SignedMeterValueType $signedMeterValue = null;

    /**
     * Represents a UnitOfMeasure with a multiplier
     */
    public ?UnitOfMeasureType $unitOfMeasure = null;

    /**
     * This class does not get 'AdditionalProperties = false' in the schema generation, so it can be extended with arbitrary JSON properties to allow adding custom data.
     */
    public ?object $customData = null;

    public function __construct(
        float $value,
        ?Measurand $measurand = null,
        ?ReadingContext $context = null,
        ?Phase $phase = null,
        ?Location $location = null,
        ?SignedMeterValueType $signedMeterValue = null,
        ?UnitOfMeasureType $unitOfMeasure = null,
        ?object $customData = null,
    ) {
        $this->value = $value;
        $this->measurand = $measurand;
        $this->context = $context;
        $this->phase = $phase;
        $this->location = $location;
        $this->signedMeterValue = $signedMeterValue;
        $this->unitOfMeasure = $unitOfMeasure;
        $this->customData = $customData;
    }
}
