<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V21\Datatypes;

use VampireEnergy\Ocpp\Datatype;
use VampireEnergy\Ocpp\V21\Enums\CostDimension;

class CostDimensionType extends Datatype
{
    /**
     * Type of cost dimension: energy, power, time, etc.
     */
    public CostDimension $type;

    /**
     * Volume of the dimension consumed, measured according to the dimension type.
     */
    public float $volume;

    /**
     * This class does not get 'AdditionalProperties = false' in the schema generation, so it can be extended with arbitrary JSON properties to allow adding custom data.
     */
    public ?object $customData = null;

    public function __construct(CostDimension $type, float $volume, ?object $customData = null)
    {
        $this->type = $type;
        $this->volume = $volume;
        $this->customData = $customData;
    }
}
