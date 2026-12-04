<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V16\Datatypes;

use VampireEnergy\Ocpp\Attributes\ListOf;
use VampireEnergy\Ocpp\Datatype;

class MeterValue extends Datatype
{
    public string $timestamp;

    /**
     * @var list<SampledValue>
     */
    #[ListOf(SampledValue::class)]
    public array $sampledValue;

    /**
     * @param  list<SampledValue>  $sampledValue
     */
    public function __construct(string $timestamp, array $sampledValue)
    {
        $this->timestamp = $timestamp;
        $this->sampledValue = $sampledValue;
    }
}
