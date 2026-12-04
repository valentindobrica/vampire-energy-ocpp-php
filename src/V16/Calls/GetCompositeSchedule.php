<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V16\Calls;

use VampireEnergy\Ocpp\Messages\Call;
use VampireEnergy\Ocpp\V16\Enums\ChargingRateUnitType;

class GetCompositeSchedule extends Call
{
    public int $connectorId;

    public int $duration;

    public ?ChargingRateUnitType $chargingRateUnit = null;

    public function __construct(
        int $connectorId,
        int $duration,
        ?ChargingRateUnitType $chargingRateUnit = null,
        ?string $uniqueId = null,
    ) {
        parent::__construct($uniqueId);

        $this->connectorId = $connectorId;
        $this->duration = $duration;
        $this->chargingRateUnit = $chargingRateUnit;
    }
}
