<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V201\Datatypes;

use VampireEnergy\Ocpp\Attributes\ListOf;
use VampireEnergy\Ocpp\Datatype;
use VampireEnergy\Ocpp\V201\Enums\ChargingRateUnit;

class CompositeScheduleType extends Datatype
{
    /**
     * This class does not get 'AdditionalProperties = false' in the schema generation, so it can be extended with arbitrary JSON properties to allow adding custom data.
     */
    public ?object $customData = null;

    /**
     * @var list<ChargingSchedulePeriodType>
     */
    #[ListOf(ChargingSchedulePeriodType::class)]
    public array $chargingSchedulePeriod;

    /**
     * The ID of the EVSE for which the
     * schedule is requested. When evseid=0, the
     * Charging Station calculated the expected
     * consumption for the grid connection.
     */
    public int $evseId;

    /**
     * Duration of the schedule in seconds.
     */
    public int $duration;

    /**
     * Composite_ Schedule. Start. Date_ Time
     * urn:x-oca:ocpp:uid:1:569456
     * Date and time at which the schedule becomes active. All time measurements within the schedule are relative to this timestamp.
     */
    public string $scheduleStart;

    /**
     * The unit of measure Limit is
     * expressed in.
     */
    public ChargingRateUnit $chargingRateUnit;

    /**
     * @param  list<ChargingSchedulePeriodType>  $chargingSchedulePeriod
     */
    public function __construct(
        array $chargingSchedulePeriod,
        int $evseId,
        int $duration,
        string $scheduleStart,
        ChargingRateUnit $chargingRateUnit,
        ?object $customData = null,
    ) {
        $this->customData = $customData;
        $this->chargingSchedulePeriod = $chargingSchedulePeriod;
        $this->evseId = $evseId;
        $this->duration = $duration;
        $this->scheduleStart = $scheduleStart;
        $this->chargingRateUnit = $chargingRateUnit;
    }
}
