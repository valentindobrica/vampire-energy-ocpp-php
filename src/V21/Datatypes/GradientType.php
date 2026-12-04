<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V21\Datatypes;

use VampireEnergy\Ocpp\Datatype;

class GradientType extends Datatype
{
    /**
     * Id of setting
     */
    public int $priority;

    /**
     * Default ramp rate in seconds (0 if not applicable)
     */
    public float $gradient;

    /**
     * Soft-start ramp rate in seconds (0 if not applicable)
     */
    public float $softGradient;

    /**
     * This class does not get 'AdditionalProperties = false' in the schema generation, so it can be extended with arbitrary JSON properties to allow adding custom data.
     */
    public ?object $customData = null;

    public function __construct(int $priority, float $gradient, float $softGradient, ?object $customData = null)
    {
        $this->priority = $priority;
        $this->gradient = $gradient;
        $this->softGradient = $softGradient;
        $this->customData = $customData;
    }
}
