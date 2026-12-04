<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V21\Calls;

use VampireEnergy\Ocpp\Messages\Call;

class UnlockConnector extends Call
{
    /**
     * This contains the identifier of the EVSE for which a connector needs to be unlocked.
     */
    public int $evseId;

    /**
     * This contains the identifier of the connector that needs to be unlocked.
     */
    public int $connectorId;

    /**
     * This class does not get 'AdditionalProperties = false' in the schema generation, so it can be extended with arbitrary JSON properties to allow adding custom data.
     */
    public ?object $customData = null;

    public function __construct(int $evseId, int $connectorId, ?object $customData = null, ?string $uniqueId = null)
    {
        parent::__construct($uniqueId);

        $this->evseId = $evseId;
        $this->connectorId = $connectorId;
        $this->customData = $customData;
    }
}
