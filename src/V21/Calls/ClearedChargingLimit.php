<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V21\Calls;

use VampireEnergy\Ocpp\Messages\Call;

class ClearedChargingLimit extends Call
{
    /**
     * Source of the charging limit. Allowed values defined in Appendix as ChargingLimitSourceEnumStringType.
     */
    public string $chargingLimitSource;

    /**
     * EVSE Identifier.
     */
    public ?int $evseId = null;

    /**
     * This class does not get 'AdditionalProperties = false' in the schema generation, so it can be extended with arbitrary JSON properties to allow adding custom data.
     */
    public ?object $customData = null;

    public function __construct(
        string $chargingLimitSource,
        ?int $evseId = null,
        ?object $customData = null,
        ?string $uniqueId = null,
    ) {
        parent::__construct($uniqueId);

        $this->chargingLimitSource = $chargingLimitSource;
        $this->evseId = $evseId;
        $this->customData = $customData;
    }
}
