<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V21\Calls;

use VampireEnergy\Ocpp\Attributes\ListOf;
use VampireEnergy\Ocpp\Messages\Call;
use VampireEnergy\Ocpp\V21\Datatypes\ChargingLimitType;
use VampireEnergy\Ocpp\V21\Datatypes\ChargingScheduleType;

class NotifyChargingLimit extends Call
{
    /**
     * @var list<ChargingScheduleType>|null
     */
    #[ListOf(ChargingScheduleType::class)]
    public ?array $chargingSchedule = null;

    /**
     * The EVSE to which the charging limit is set. If absent or when zero, it applies to the entire Charging Station.
     */
    public ?int $evseId = null;

    public ChargingLimitType $chargingLimit;

    /**
     * This class does not get 'AdditionalProperties = false' in the schema generation, so it can be extended with arbitrary JSON properties to allow adding custom data.
     */
    public ?object $customData = null;

    /**
     * @param  list<ChargingScheduleType>|null  $chargingSchedule
     */
    public function __construct(
        ChargingLimitType $chargingLimit,
        ?array $chargingSchedule = null,
        ?int $evseId = null,
        ?object $customData = null,
        ?string $uniqueId = null,
    ) {
        parent::__construct($uniqueId);

        $this->chargingSchedule = $chargingSchedule;
        $this->evseId = $evseId;
        $this->chargingLimit = $chargingLimit;
        $this->customData = $customData;
    }
}
