<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V21\Datatypes;

use VampireEnergy\Ocpp\Datatype;

class V2XSignalWattPointType extends Datatype
{
    /**
     * Signal value from an AFRRSignalRequest.
     */
    public int $signal;

    /**
     * Power in W to charge (positive) or discharge (negative) at specified frequency.
     */
    public float $power;

    /**
     * This class does not get 'AdditionalProperties = false' in the schema generation, so it can be extended with arbitrary JSON properties to allow adding custom data.
     */
    public ?object $customData = null;

    public function __construct(int $signal, float $power, ?object $customData = null)
    {
        $this->signal = $signal;
        $this->power = $power;
        $this->customData = $customData;
    }
}
