<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V21\Calls;

use VampireEnergy\Ocpp\Messages\Call;
use VampireEnergy\Ocpp\V21\Datatypes\ChargingStationType;
use VampireEnergy\Ocpp\V21\Enums\BootReason;

class BootNotification extends Call
{
    /**
     * The physical system where an Electrical Vehicle (EV) can be charged.
     */
    public ChargingStationType $chargingStation;

    /**
     * This contains the reason for sending this message to the CSMS.
     */
    public BootReason $reason;

    /**
     * This class does not get 'AdditionalProperties = false' in the schema generation, so it can be extended with arbitrary JSON properties to allow adding custom data.
     */
    public ?object $customData = null;

    public function __construct(
        ChargingStationType $chargingStation,
        BootReason $reason,
        ?object $customData = null,
        ?string $uniqueId = null,
    ) {
        parent::__construct($uniqueId);

        $this->chargingStation = $chargingStation;
        $this->reason = $reason;
        $this->customData = $customData;
    }
}
