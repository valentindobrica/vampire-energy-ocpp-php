<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V201\CallResults;

use VampireEnergy\Ocpp\Messages\CallResult;

class GetLocalListVersion extends CallResult
{
    /**
     * This class does not get 'AdditionalProperties = false' in the schema generation, so it can be extended with arbitrary JSON properties to allow adding custom data.
     */
    public ?object $customData = null;

    /**
     * This contains the current version number of the local authorization list in the Charging Station.
     */
    public int $versionNumber;

    public function __construct(string $uniqueId, int $versionNumber, ?object $customData = null)
    {
        parent::__construct($uniqueId);

        $this->customData = $customData;
        $this->versionNumber = $versionNumber;
    }
}
