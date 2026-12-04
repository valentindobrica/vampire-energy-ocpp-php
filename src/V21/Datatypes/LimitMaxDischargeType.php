<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V21\Datatypes;

use VampireEnergy\Ocpp\Datatype;

class LimitMaxDischargeType extends Datatype
{
    /**
     * Priority of setting (0=highest)
     */
    public int $priority;

    /**
     * Only for PowerMonitoring. +
     *     The value specifies a percentage (0 to 100) of the rated maximum discharge power of EV.
     *     The PowerMonitoring curve becomes active when power exceeds this percentage.
     */
    public ?float $pctMaxDischargePower = null;

    public ?DERCurveType $powerMonitoringMustTrip = null;

    /**
     * Time when this setting becomes active
     */
    public ?string $startTime = null;

    /**
     * Duration in seconds that this setting is active
     */
    public ?float $duration = null;

    /**
     * This class does not get 'AdditionalProperties = false' in the schema generation, so it can be extended with arbitrary JSON properties to allow adding custom data.
     */
    public ?object $customData = null;

    public function __construct(
        int $priority,
        ?float $pctMaxDischargePower = null,
        ?DERCurveType $powerMonitoringMustTrip = null,
        ?string $startTime = null,
        ?float $duration = null,
        ?object $customData = null,
    ) {
        $this->priority = $priority;
        $this->pctMaxDischargePower = $pctMaxDischargePower;
        $this->powerMonitoringMustTrip = $powerMonitoringMustTrip;
        $this->startTime = $startTime;
        $this->duration = $duration;
        $this->customData = $customData;
    }
}
