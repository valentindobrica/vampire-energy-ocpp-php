<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V21\Datatypes;

use VampireEnergy\Ocpp\Datatype;

class AdditionalSelectedServicesType extends Datatype
{
    /**
     * Part of ISO 15118-20 price schedule.
     */
    public RationalNumberType $serviceFee;

    /**
     * Human readable string to identify this service.
     */
    public string $serviceName;

    /**
     * This class does not get 'AdditionalProperties = false' in the schema generation, so it can be extended with arbitrary JSON properties to allow adding custom data.
     */
    public ?object $customData = null;

    public function __construct(RationalNumberType $serviceFee, string $serviceName, ?object $customData = null)
    {
        $this->serviceFee = $serviceFee;
        $this->serviceName = $serviceName;
        $this->customData = $customData;
    }
}
