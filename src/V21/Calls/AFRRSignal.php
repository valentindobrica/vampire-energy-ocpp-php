<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V21\Calls;

use VampireEnergy\Ocpp\Messages\Call;

class AFRRSignal extends Call
{
    /**
     * Time when signal becomes active.
     */
    public string $timestamp;

    /**
     * Value of signal in _v2xSignalWattCurve_.
     */
    public int $signal;

    /**
     * This class does not get 'AdditionalProperties = false' in the schema generation, so it can be extended with arbitrary JSON properties to allow adding custom data.
     */
    public ?object $customData = null;

    public function __construct(string $timestamp, int $signal, ?object $customData = null, ?string $uniqueId = null)
    {
        parent::__construct($uniqueId);

        $this->timestamp = $timestamp;
        $this->signal = $signal;
        $this->customData = $customData;
    }
}
