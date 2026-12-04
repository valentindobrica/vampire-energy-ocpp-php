<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V21\Calls;

use VampireEnergy\Ocpp\Messages\Call;
use VampireEnergy\Ocpp\V21\Datatypes\NetworkConnectionProfileType;

class SetNetworkProfile extends Call
{
    /**
     * Slot in which the configuration should be stored.
     */
    public int $configurationSlot;

    /**
     * The NetworkConnectionProfile defines the functional and technical parameters of a communication link.
     */
    public NetworkConnectionProfileType $connectionData;

    /**
     * This class does not get 'AdditionalProperties = false' in the schema generation, so it can be extended with arbitrary JSON properties to allow adding custom data.
     */
    public ?object $customData = null;

    public function __construct(
        int $configurationSlot,
        NetworkConnectionProfileType $connectionData,
        ?object $customData = null,
        ?string $uniqueId = null,
    ) {
        parent::__construct($uniqueId);

        $this->configurationSlot = $configurationSlot;
        $this->connectionData = $connectionData;
        $this->customData = $customData;
    }
}
