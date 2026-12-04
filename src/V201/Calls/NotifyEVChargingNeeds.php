<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V201\Calls;

use VampireEnergy\Ocpp\Messages\Call;
use VampireEnergy\Ocpp\V201\Datatypes\ChargingNeedsType;

class NotifyEVChargingNeeds extends Call
{
    /**
     * This class does not get 'AdditionalProperties = false' in the schema generation, so it can be extended with arbitrary JSON properties to allow adding custom data.
     */
    public ?object $customData = null;

    /**
     * Contains the maximum schedule tuples the car supports per schedule.
     */
    public ?int $maxScheduleTuples = null;

    /**
     * Charging_ Needs
     * urn:x-oca:ocpp:uid:2:233249
     */
    public ChargingNeedsType $chargingNeeds;

    /**
     * Defines the EVSE and connector to which the EV is connected. EvseId may not be 0.
     */
    public int $evseId;

    public function __construct(
        ChargingNeedsType $chargingNeeds,
        int $evseId,
        ?object $customData = null,
        ?int $maxScheduleTuples = null,
        ?string $uniqueId = null,
    ) {
        parent::__construct($uniqueId);

        $this->customData = $customData;
        $this->maxScheduleTuples = $maxScheduleTuples;
        $this->chargingNeeds = $chargingNeeds;
        $this->evseId = $evseId;
    }
}
