<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V201\Calls;

use VampireEnergy\Ocpp\Messages\Call;
use VampireEnergy\Ocpp\V201\Enums\Reset as ResetEnum;

class Reset extends Call
{
    /**
     * This class does not get 'AdditionalProperties = false' in the schema generation, so it can be extended with arbitrary JSON properties to allow adding custom data.
     */
    public ?object $customData = null;

    /**
     * This contains the type of reset that the Charging Station or EVSE should perform.
     */
    public ResetEnum $type;

    /**
     * This contains the ID of a specific EVSE that needs to be reset, instead of the entire Charging Station.
     */
    public ?int $evseId = null;

    public function __construct(
        ResetEnum $type,
        ?object $customData = null,
        ?int $evseId = null,
        ?string $uniqueId = null,
    ) {
        parent::__construct($uniqueId);

        $this->customData = $customData;
        $this->type = $type;
        $this->evseId = $evseId;
    }
}
