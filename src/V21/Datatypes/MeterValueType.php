<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V21\Datatypes;

use VampireEnergy\Ocpp\Attributes\ListOf;
use VampireEnergy\Ocpp\Datatype;

class MeterValueType extends Datatype
{
    /**
     * @var list<SampledValueType>
     */
    #[ListOf(SampledValueType::class)]
    public array $sampledValue;

    /**
     * Timestamp for measured value(s).
     */
    public string $timestamp;

    /**
     * This class does not get 'AdditionalProperties = false' in the schema generation, so it can be extended with arbitrary JSON properties to allow adding custom data.
     */
    public ?object $customData = null;

    /**
     * @param  list<SampledValueType>  $sampledValue
     */
    public function __construct(array $sampledValue, string $timestamp, ?object $customData = null)
    {
        $this->sampledValue = $sampledValue;
        $this->timestamp = $timestamp;
        $this->customData = $customData;
    }
}
