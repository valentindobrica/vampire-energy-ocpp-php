<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V16\Datatypes;

use VampireEnergy\Ocpp\Datatype;

class ChargingSchedulePeriod extends Datatype
{
    public int $startPeriod;

    public float $limit;

    public ?int $numberPhases = null;

    public function __construct(int $startPeriod, float $limit, ?int $numberPhases = null)
    {
        $this->startPeriod = $startPeriod;
        $this->limit = $limit;
        $this->numberPhases = $numberPhases;
    }
}
