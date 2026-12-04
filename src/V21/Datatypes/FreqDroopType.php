<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V21\Datatypes;

use VampireEnergy\Ocpp\Datatype;

class FreqDroopType extends Datatype
{
    /**
     * Priority of setting (0=highest)
     */
    public int $priority;

    /**
     * Over-frequency start of droop
     */
    public float $overFreq;

    /**
     * Under-frequency start of droop
     */
    public float $underFreq;

    /**
     * Over-frequency droop per unit, oFDroop
     */
    public float $overDroop;

    /**
     * Under-frequency droop per unit, uFDroop
     */
    public float $underDroop;

    /**
     * Open loop response time in seconds
     */
    public float $responseTime;

    /**
     * Time when this setting becomes active
     */
    public ?string $startTime = null;

    /**
     * Duration in seconds that this setting is active
     */
    public ?float $duration = null;

    /**
     * This class does not get 'AdditionalProperties = false' in the schema generation, so it can be extended with arbitrary JSON properties to allow adding custom data.
     */
    public ?object $customData = null;

    public function __construct(
        int $priority,
        float $overFreq,
        float $underFreq,
        float $overDroop,
        float $underDroop,
        float $responseTime,
        ?string $startTime = null,
        ?float $duration = null,
        ?object $customData = null,
    ) {
        $this->priority = $priority;
        $this->overFreq = $overFreq;
        $this->underFreq = $underFreq;
        $this->overDroop = $overDroop;
        $this->underDroop = $underDroop;
        $this->responseTime = $responseTime;
        $this->startTime = $startTime;
        $this->duration = $duration;
        $this->customData = $customData;
    }
}
