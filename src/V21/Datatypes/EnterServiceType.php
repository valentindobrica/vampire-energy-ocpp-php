<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V21\Datatypes;

use VampireEnergy\Ocpp\Datatype;

class EnterServiceType extends Datatype
{
    /**
     * Priority of setting (0=highest)
     */
    public int $priority;

    /**
     * Enter service voltage high
     */
    public float $highVoltage;

    /**
     * Enter service voltage low
     */
    public float $lowVoltage;

    /**
     * Enter service frequency high
     */
    public float $highFreq;

    /**
     * Enter service frequency low
     */
    public float $lowFreq;

    /**
     * Enter service delay
     */
    public ?float $delay = null;

    /**
     * Enter service randomized delay
     */
    public ?float $randomDelay = null;

    /**
     * Enter service ramp rate in seconds
     */
    public ?float $rampRate = null;

    /**
     * This class does not get 'AdditionalProperties = false' in the schema generation, so it can be extended with arbitrary JSON properties to allow adding custom data.
     */
    public ?object $customData = null;

    public function __construct(
        int $priority,
        float $highVoltage,
        float $lowVoltage,
        float $highFreq,
        float $lowFreq,
        ?float $delay = null,
        ?float $randomDelay = null,
        ?float $rampRate = null,
        ?object $customData = null,
    ) {
        $this->priority = $priority;
        $this->highVoltage = $highVoltage;
        $this->lowVoltage = $lowVoltage;
        $this->highFreq = $highFreq;
        $this->lowFreq = $lowFreq;
        $this->delay = $delay;
        $this->randomDelay = $randomDelay;
        $this->rampRate = $rampRate;
        $this->customData = $customData;
    }
}
