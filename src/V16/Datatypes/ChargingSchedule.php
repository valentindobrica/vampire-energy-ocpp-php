<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V16\Datatypes;

use VampireEnergy\Ocpp\Attributes\ListOf;
use VampireEnergy\Ocpp\Datatype;
use VampireEnergy\Ocpp\V16\Enums\ChargingRateUnitType;

class ChargingSchedule extends Datatype
{
    public ?int $duration = null;

    public ?string $startSchedule = null;

    public ChargingRateUnitType $chargingRateUnit;

    /**
     * @var list<ChargingSchedulePeriod>
     */
    #[ListOf(ChargingSchedulePeriod::class)]
    public array $chargingSchedulePeriod;

    public ?float $minChargingRate = null;

    /**
     * @param  list<ChargingSchedulePeriod>  $chargingSchedulePeriod
     */
    public function __construct(
        ChargingRateUnitType $chargingRateUnit,
        array $chargingSchedulePeriod,
        ?int $duration = null,
        ?string $startSchedule = null,
        ?float $minChargingRate = null,
    ) {
        $this->duration = $duration;
        $this->startSchedule = $startSchedule;
        $this->chargingRateUnit = $chargingRateUnit;
        $this->chargingSchedulePeriod = $chargingSchedulePeriod;
        $this->minChargingRate = $minChargingRate;
    }
}
