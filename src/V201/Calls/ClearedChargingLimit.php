<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V201\Calls;

use VampireEnergy\Ocpp\Messages\Call;
use VampireEnergy\Ocpp\V201\Enums\ChargingLimitSource;

class ClearedChargingLimit extends Call
{
    /**
     * This class does not get 'AdditionalProperties = false' in the schema generation, so it can be extended with arbitrary JSON properties to allow adding custom data.
     */
    public ?object $customData = null;

    /**
     * Source of the charging limit.
     */
    public ChargingLimitSource $chargingLimitSource;

    /**
     * EVSE Identifier.
     */
    public ?int $evseId = null;

    public function __construct(
        ChargingLimitSource $chargingLimitSource,
        ?object $customData = null,
        ?int $evseId = null,
        ?string $uniqueId = null,
    ) {
        parent::__construct($uniqueId);

        $this->customData = $customData;
        $this->chargingLimitSource = $chargingLimitSource;
        $this->evseId = $evseId;
    }
}
