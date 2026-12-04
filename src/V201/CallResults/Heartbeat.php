<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V201\CallResults;

use VampireEnergy\Ocpp\Messages\CallResult;

class Heartbeat extends CallResult
{
    /**
     * This class does not get 'AdditionalProperties = false' in the schema generation, so it can be extended with arbitrary JSON properties to allow adding custom data.
     */
    public ?object $customData = null;

    /**
     * Contains the current time of the CSMS.
     */
    public string $currentTime;

    public function __construct(string $uniqueId, string $currentTime, ?object $customData = null)
    {
        parent::__construct($uniqueId);

        $this->customData = $customData;
        $this->currentTime = $currentTime;
    }
}
