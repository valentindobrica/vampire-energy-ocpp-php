<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V16\Datatypes;

use VampireEnergy\Ocpp\Datatype;

class LogParametersType extends Datatype
{
    public string $remoteLocation;

    public ?string $oldestTimestamp = null;

    public ?string $latestTimestamp = null;

    public function __construct(
        string $remoteLocation,
        ?string $oldestTimestamp = null,
        ?string $latestTimestamp = null,
    ) {
        $this->remoteLocation = $remoteLocation;
        $this->oldestTimestamp = $oldestTimestamp;
        $this->latestTimestamp = $latestTimestamp;
    }
}
