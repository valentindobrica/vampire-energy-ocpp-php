<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V21\Calls;

use VampireEnergy\Ocpp\Messages\Call;

class ClearTariffs extends Call
{
    /**
     * List of tariff Ids to clear. When absent clears all tariffs at _evseId_.
     *
     * @var list<string>|null
     */
    public ?array $tariffIds = null;

    /**
     * When present only clear tariffs matching _tariffIds_ at EVSE _evseId_.
     */
    public ?int $evseId = null;

    /**
     * This class does not get 'AdditionalProperties = false' in the schema generation, so it can be extended with arbitrary JSON properties to allow adding custom data.
     */
    public ?object $customData = null;

    /**
     * @param  list<string>|null  $tariffIds
     */
    public function __construct(
        ?array $tariffIds = null,
        ?int $evseId = null,
        ?object $customData = null,
        ?string $uniqueId = null,
    ) {
        parent::__construct($uniqueId);

        $this->tariffIds = $tariffIds;
        $this->evseId = $evseId;
        $this->customData = $customData;
    }
}
