<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V16\Calls;

use VampireEnergy\Ocpp\Messages\Call;
use VampireEnergy\Ocpp\V16\Datatypes\ChargingProfile;

class RemoteStartTransaction extends Call
{
    public ?int $connectorId = null;

    public string $idTag;

    public ?ChargingProfile $chargingProfile = null;

    public function __construct(
        string $idTag,
        ?int $connectorId = null,
        ?ChargingProfile $chargingProfile = null,
        ?string $uniqueId = null,
    ) {
        parent::__construct($uniqueId);

        $this->connectorId = $connectorId;
        $this->idTag = $idTag;
        $this->chargingProfile = $chargingProfile;
    }
}
