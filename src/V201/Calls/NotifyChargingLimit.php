<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V201\Calls;

use VampireEnergy\Ocpp\Attributes\ListOf;
use VampireEnergy\Ocpp\Messages\Call;
use VampireEnergy\Ocpp\V201\Datatypes\ChargingLimitType;
use VampireEnergy\Ocpp\V201\Datatypes\ChargingScheduleType;

class NotifyChargingLimit extends Call
{
    /**
     * This class does not get 'AdditionalProperties = false' in the schema generation, so it can be extended with arbitrary JSON properties to allow adding custom data.
     */
    public ?object $customData = null;

    /**
     * @var list<ChargingScheduleType>|null
     */
    #[ListOf(ChargingScheduleType::class)]
    public ?array $chargingSchedule = null;

    /**
     * The charging schedule contained in this notification applies to an EVSE. evseId must be > 0.
     */
    public ?int $evseId = null;

    /**
     * Charging_ Limit
     * urn:x-enexis:ecdm:uid:2:234489
     */
    public ChargingLimitType $chargingLimit;

    /**
     * @param  list<ChargingScheduleType>|null  $chargingSchedule
     */
    public function __construct(
        ChargingLimitType $chargingLimit,
        ?object $customData = null,
        ?array $chargingSchedule = null,
        ?int $evseId = null,
        ?string $uniqueId = null,
    ) {
        parent::__construct($uniqueId);

        $this->customData = $customData;
        $this->chargingSchedule = $chargingSchedule;
        $this->evseId = $evseId;
        $this->chargingLimit = $chargingLimit;
    }
}
