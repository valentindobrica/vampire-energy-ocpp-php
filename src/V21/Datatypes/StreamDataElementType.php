<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V21\Datatypes;

use VampireEnergy\Ocpp\Datatype;

class StreamDataElementType extends Datatype
{
    /**
     * Offset relative to _basetime_ of this message. _basetime_ + _t_ is timestamp of recorded value.
     */
    public float $t;

    public string $v;

    /**
     * This class does not get 'AdditionalProperties = false' in the schema generation, so it can be extended with arbitrary JSON properties to allow adding custom data.
     */
    public ?object $customData = null;

    public function __construct(float $t, string $v, ?object $customData = null)
    {
        $this->t = $t;
        $this->v = $v;
        $this->customData = $customData;
    }
}
