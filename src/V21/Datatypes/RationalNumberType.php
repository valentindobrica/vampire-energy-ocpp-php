<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V21\Datatypes;

use VampireEnergy\Ocpp\Datatype;

class RationalNumberType extends Datatype
{
    /**
     * The exponent to base 10 (dec)
     */
    public int $exponent;

    /**
     * Value which shall be multiplied.
     */
    public int $value;

    /**
     * This class does not get 'AdditionalProperties = false' in the schema generation, so it can be extended with arbitrary JSON properties to allow adding custom data.
     */
    public ?object $customData = null;

    public function __construct(int $exponent, int $value, ?object $customData = null)
    {
        $this->exponent = $exponent;
        $this->value = $value;
        $this->customData = $customData;
    }
}
