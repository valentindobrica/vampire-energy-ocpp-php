<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V16\Calls;

use VampireEnergy\Ocpp\Messages\Call;
use VampireEnergy\Ocpp\V16\Enums\ChargingProfilePurposeType;

class ClearChargingProfile extends Call
{
    public ?int $id = null;

    public ?int $connectorId = null;

    public ?ChargingProfilePurposeType $chargingProfilePurpose = null;

    public ?int $stackLevel = null;

    public function __construct(
        ?int $id = null,
        ?int $connectorId = null,
        ?ChargingProfilePurposeType $chargingProfilePurpose = null,
        ?int $stackLevel = null,
        ?string $uniqueId = null,
    ) {
        parent::__construct($uniqueId);

        $this->id = $id;
        $this->connectorId = $connectorId;
        $this->chargingProfilePurpose = $chargingProfilePurpose;
        $this->stackLevel = $stackLevel;
    }
}
