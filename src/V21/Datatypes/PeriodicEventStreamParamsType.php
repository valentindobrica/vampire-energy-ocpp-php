<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V21\Datatypes;

use VampireEnergy\Ocpp\Datatype;

class PeriodicEventStreamParamsType extends Datatype
{
    /**
     * Time in seconds after which stream data is sent.
     */
    public ?int $interval = null;

    /**
     * Number of items to be sent together in stream.
     */
    public ?int $values = null;

    /**
     * This class does not get 'AdditionalProperties = false' in the schema generation, so it can be extended with arbitrary JSON properties to allow adding custom data.
     */
    public ?object $customData = null;

    public function __construct(?int $interval = null, ?int $values = null, ?object $customData = null)
    {
        $this->interval = $interval;
        $this->values = $values;
        $this->customData = $customData;
    }
}
