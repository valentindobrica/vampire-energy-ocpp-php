<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V16\Calls;

use VampireEnergy\Ocpp\Messages\Call;
use VampireEnergy\Ocpp\V16\Datatypes\ChargingProfile;

class SetChargingProfile extends Call
{
    public int $connectorId;

    public ChargingProfile $csChargingProfiles;

    public function __construct(int $connectorId, ChargingProfile $csChargingProfiles, ?string $uniqueId = null)
    {
        parent::__construct($uniqueId);

        $this->connectorId = $connectorId;
        $this->csChargingProfiles = $csChargingProfiles;
    }
}
