<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V21\Calls;

use VampireEnergy\Ocpp\Messages\Call;

class ClearDisplayMessage extends Call
{
    /**
     * Id of the message that SHALL be removed from the Charging Station.
     */
    public int $id;

    /**
     * This class does not get 'AdditionalProperties = false' in the schema generation, so it can be extended with arbitrary JSON properties to allow adding custom data.
     */
    public ?object $customData = null;

    public function __construct(int $id, ?object $customData = null, ?string $uniqueId = null)
    {
        parent::__construct($uniqueId);

        $this->id = $id;
        $this->customData = $customData;
    }
}
