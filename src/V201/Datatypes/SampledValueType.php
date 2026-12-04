<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V201\Datatypes;

use VampireEnergy\Ocpp\Datatype;
use VampireEnergy\Ocpp\V201\Enums\Location;
use VampireEnergy\Ocpp\V201\Enums\Measurand;
use VampireEnergy\Ocpp\V201\Enums\Phase;
use VampireEnergy\Ocpp\V201\Enums\ReadingContext;

class SampledValueType extends Datatype
{
    /**
     * This class does not get 'AdditionalProperties = false' in the schema generation, so it can be extended with arbitrary JSON properties to allow adding custom data.
     */
    public ?object $customData = null;

    /**
     * Sampled_ Value. Value. Measure
     * urn:x-oca:ocpp:uid:1:569260
     * Indicates the measured value.
     */
    public float $value;

    /**
     * Sampled_ Value. Context. Reading_ Context_ Code
     * urn:x-oca:ocpp:uid:1:569261
     * Type of detail value: start, end or sample. Default = "Sample.Periodic"
     */
    public ?ReadingContext $context = null;

    /**
     * Sampled_ Value. Measurand. Measurand_ Code
     * urn:x-oca:ocpp:uid:1:569263
     * Type of measurement. Default = "Energy.Active.Import.Register"
     */
    public ?Measurand $measurand = null;

    /**
     * Sampled_ Value. Phase. Phase_ Code
     * urn:x-oca:ocpp:uid:1:569264
     * Indicates how the measured value is to be interpreted. For instance between L1 and neutral (L1-N) Please note that not all values of phase are applicable to all Measurands. When phase is absent, the measured value is interpreted as an overall value.
     */
    public ?Phase $phase = null;

    /**
     * Sampled_ Value. Location. Location_ Code
     * urn:x-oca:ocpp:uid:1:569265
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

    public function __construct(
        float $value,
        ?object $customData = null,
        ?ReadingContext $context = null,
        ?Measurand $measurand = null,
        ?Phase $phase = null,
        ?Location $location = null,
        ?SignedMeterValueType $signedMeterValue = null,
        ?UnitOfMeasureType $unitOfMeasure = null,
    ) {
        $this->customData = $customData;
        $this->value = $value;
        $this->context = $context;
        $this->measurand = $measurand;
        $this->phase = $phase;
        $this->location = $location;
        $this->signedMeterValue = $signedMeterValue;
        $this->unitOfMeasure = $unitOfMeasure;
    }
}
