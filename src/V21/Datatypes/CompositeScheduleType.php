<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V21\Datatypes;

use VampireEnergy\Ocpp\Attributes\ListOf;
use VampireEnergy\Ocpp\Datatype;
use VampireEnergy\Ocpp\V21\Enums\ChargingRateUnit;

class CompositeScheduleType extends Datatype
{
    public int $evseId;

    public int $duration;

    public string $scheduleStart;

    public ChargingRateUnit $chargingRateUnit;

    /**
     * @var list<ChargingSchedulePeriodType>
     */
    #[ListOf(ChargingSchedulePeriodType::class)]
    public array $chargingSchedulePeriod;

    /**
     * This class does not get 'AdditionalProperties = false' in the schema generation, so it can be extended with arbitrary JSON properties to allow adding custom data.
     */
    public ?object $customData = null;

    /**
     * @param  list<ChargingSchedulePeriodType>  $chargingSchedulePeriod
     */
    public function __construct(
        int $evseId,
        int $duration,
        string $scheduleStart,
        ChargingRateUnit $chargingRateUnit,
        array $chargingSchedulePeriod,
        ?object $customData = null,
    ) {
        $this->evseId = $evseId;
        $this->duration = $duration;
        $this->scheduleStart = $scheduleStart;
        $this->chargingRateUnit = $chargingRateUnit;
        $this->chargingSchedulePeriod = $chargingSchedulePeriod;
        $this->customData = $customData;
    }
}
