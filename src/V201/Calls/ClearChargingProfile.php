<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V201\Calls;

use VampireEnergy\Ocpp\Messages\Call;
use VampireEnergy\Ocpp\V201\Datatypes\ClearChargingProfileType;

class ClearChargingProfile extends Call
{
    /**
     * This class does not get 'AdditionalProperties = false' in the schema generation, so it can be extended with arbitrary JSON properties to allow adding custom data.
     */
    public ?object $customData = null;

    /**
     * The Id of the charging profile to clear.
     */
    public ?int $chargingProfileId = null;

    /**
     * Charging_ Profile
     * urn:x-oca:ocpp:uid:2:233255
     * A ChargingProfile consists of a ChargingSchedule, describing the amount of power or current that can be delivered per time interval.
     */
    public ?ClearChargingProfileType $chargingProfileCriteria = null;

    public function __construct(
        ?object $customData = null,
        ?int $chargingProfileId = null,
        ?ClearChargingProfileType $chargingProfileCriteria = null,
        ?string $uniqueId = null,
    ) {
        parent::__construct($uniqueId);

        $this->customData = $customData;
        $this->chargingProfileId = $chargingProfileId;
        $this->chargingProfileCriteria = $chargingProfileCriteria;
    }
}
