<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V21\Datatypes;

use VampireEnergy\Ocpp\Attributes\ListOf;
use VampireEnergy\Ocpp\Datatype;
use VampireEnergy\Ocpp\V21\Enums\DERUnit;

class DERCurveType extends Datatype
{
    /**
     * @var list<DERCurvePointsType>
     */
    #[ListOf(DERCurvePointsType::class)]
    public array $curveData;

    public ?HysteresisType $hysteresis = null;

    /**
     * Priority of curve (0=highest)
     */
    public int $priority;

    public ?ReactivePowerParamsType $reactivePowerParams = null;

    public ?VoltageParamsType $voltageParams = null;

    /**
     * Unit of the setpoint.
     */
    public DERUnit $yUnit;

    /**
     * Open loop response time, the time to ramp up to 90% of the new target in response to the change in voltage, in seconds. A value of 0 is used to mean no limit. When not present, the device should follow its default behavior.
     */
    public ?float $responseTime = null;

    /**
     * Point in time when this curve will become activated. Only absent when _default_ is true.
     */
    public ?string $startTime = null;

    /**
     * Duration in seconds that this curve will be active. Only absent when _default_ is true.
     */
    public ?float $duration = null;

    /**
     * This class does not get 'AdditionalProperties = false' in the schema generation, so it can be extended with arbitrary JSON properties to allow adding custom data.
     */
    public ?object $customData = null;

    /**
     * @param  list<DERCurvePointsType>  $curveData
     */
    public function __construct(
        array $curveData,
        int $priority,
        DERUnit $yUnit,
        ?HysteresisType $hysteresis = null,
        ?ReactivePowerParamsType $reactivePowerParams = null,
        ?VoltageParamsType $voltageParams = null,
        ?float $responseTime = null,
        ?string $startTime = null,
        ?float $duration = null,
        ?object $customData = null,
    ) {
        $this->curveData = $curveData;
        $this->hysteresis = $hysteresis;
        $this->priority = $priority;
        $this->reactivePowerParams = $reactivePowerParams;
        $this->voltageParams = $voltageParams;
        $this->yUnit = $yUnit;
        $this->responseTime = $responseTime;
        $this->startTime = $startTime;
        $this->duration = $duration;
        $this->customData = $customData;
    }
}
