<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V21\Calls;

use VampireEnergy\Ocpp\Messages\Call;
use VampireEnergy\Ocpp\V21\Datatypes\ClearChargingProfileType;

class ClearChargingProfile extends Call
{
    /**
     * The Id of the charging profile to clear.
     */
    public ?int $chargingProfileId = null;

    /**
     * A ClearChargingProfileType is a filter for charging profiles to be cleared by ClearChargingProfileRequest.
     */
    public ?ClearChargingProfileType $chargingProfileCriteria = null;

    /**
     * This class does not get 'AdditionalProperties = false' in the schema generation, so it can be extended with arbitrary JSON properties to allow adding custom data.
     */
    public ?object $customData = null;

    public function __construct(
        ?int $chargingProfileId = null,
        ?ClearChargingProfileType $chargingProfileCriteria = null,
        ?object $customData = null,
        ?string $uniqueId = null,
    ) {
        parent::__construct($uniqueId);

        $this->chargingProfileId = $chargingProfileId;
        $this->chargingProfileCriteria = $chargingProfileCriteria;
        $this->customData = $customData;
    }
}
