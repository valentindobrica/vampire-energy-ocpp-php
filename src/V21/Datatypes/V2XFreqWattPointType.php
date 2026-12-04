<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V21\Datatypes;

use VampireEnergy\Ocpp\Datatype;

class V2XFreqWattPointType extends Datatype
{
    /**
     * Net frequency in Hz.
     */
    public float $frequency;

    /**
     * Power in W to charge (positive) or discharge (negative) at specified frequency.
     */
    public float $power;

    /**
     * This class does not get 'AdditionalProperties = false' in the schema generation, so it can be extended with arbitrary JSON properties to allow adding custom data.
     */
    public ?object $customData = null;

    public function __construct(float $frequency, float $power, ?object $customData = null)
    {
        $this->frequency = $frequency;
        $this->power = $power;
        $this->customData = $customData;
    }
}
