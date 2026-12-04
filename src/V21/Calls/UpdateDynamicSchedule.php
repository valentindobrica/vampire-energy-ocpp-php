<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V21\Calls;

use VampireEnergy\Ocpp\Messages\Call;
use VampireEnergy\Ocpp\V21\Datatypes\ChargingScheduleUpdateType;

class UpdateDynamicSchedule extends Call
{
    /**
     * Id of charging profile to update.
     */
    public int $chargingProfileId;

    /**
     * Updates to a ChargingSchedulePeriodType for dynamic charging profiles.
     */
    public ChargingScheduleUpdateType $scheduleUpdate;

    /**
     * This class does not get 'AdditionalProperties = false' in the schema generation, so it can be extended with arbitrary JSON properties to allow adding custom data.
     */
    public ?object $customData = null;

    public function __construct(
        int $chargingProfileId,
        ChargingScheduleUpdateType $scheduleUpdate,
        ?object $customData = null,
        ?string $uniqueId = null,
    ) {
        parent::__construct($uniqueId);

        $this->chargingProfileId = $chargingProfileId;
        $this->scheduleUpdate = $scheduleUpdate;
        $this->customData = $customData;
    }
}
