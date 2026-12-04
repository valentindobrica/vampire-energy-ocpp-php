<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V21\Datatypes;

use VampireEnergy\Ocpp\Datatype;

class LogParametersType extends Datatype
{
    /**
     * The URL of the location at the remote system where the log should be stored.
     */
    public string $remoteLocation;

    /**
     * This contains the date and time of the oldest logging information to include in the diagnostics.
     */
    public ?string $oldestTimestamp = null;

    /**
     * This contains the date and time of the latest logging information to include in the diagnostics.
     */
    public ?string $latestTimestamp = null;

    /**
     * This class does not get 'AdditionalProperties = false' in the schema generation, so it can be extended with arbitrary JSON properties to allow adding custom data.
     */
    public ?object $customData = null;

    public function __construct(
        string $remoteLocation,
        ?string $oldestTimestamp = null,
        ?string $latestTimestamp = null,
        ?object $customData = null,
    ) {
        $this->remoteLocation = $remoteLocation;
        $this->oldestTimestamp = $oldestTimestamp;
        $this->latestTimestamp = $latestTimestamp;
        $this->customData = $customData;
    }
}
