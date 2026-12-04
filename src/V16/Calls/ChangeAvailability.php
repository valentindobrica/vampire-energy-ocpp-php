<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V16\Calls;

use VampireEnergy\Ocpp\Messages\Call;
use VampireEnergy\Ocpp\V16\Enums\AvailabilityType;

class ChangeAvailability extends Call
{
    public int $connectorId;

    public AvailabilityType $type;

    public function __construct(int $connectorId, AvailabilityType $type, ?string $uniqueId = null)
    {
        parent::__construct($uniqueId);

        $this->connectorId = $connectorId;
        $this->type = $type;
    }
}
