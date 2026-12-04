<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V21\Calls;

use VampireEnergy\Ocpp\Messages\Call;

class GetTariffs extends Call
{
    /**
     * EVSE id to get tariff from. When _evseId_ = 0, this gets tariffs from all EVSEs.
     */
    public int $evseId;

    /**
     * This class does not get 'AdditionalProperties = false' in the schema generation, so it can be extended with arbitrary JSON properties to allow adding custom data.
     */
    public ?object $customData = null;

    public function __construct(int $evseId, ?object $customData = null, ?string $uniqueId = null)
    {
        parent::__construct($uniqueId);

        $this->evseId = $evseId;
        $this->customData = $customData;
    }
}
