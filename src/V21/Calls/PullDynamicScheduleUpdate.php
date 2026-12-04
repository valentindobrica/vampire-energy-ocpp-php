<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V21\Calls;

use VampireEnergy\Ocpp\Messages\Call;

class PullDynamicScheduleUpdate extends Call
{
    /**
     * Id of charging profile to update.
     */
    public int $chargingProfileId;

    /**
     * This class does not get 'AdditionalProperties = false' in the schema generation, so it can be extended with arbitrary JSON properties to allow adding custom data.
     */
    public ?object $customData = null;

    public function __construct(int $chargingProfileId, ?object $customData = null, ?string $uniqueId = null)
    {
        parent::__construct($uniqueId);

        $this->chargingProfileId = $chargingProfileId;
        $this->customData = $customData;
    }
}
