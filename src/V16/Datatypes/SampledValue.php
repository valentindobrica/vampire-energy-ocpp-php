<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V16\Datatypes;

use VampireEnergy\Ocpp\Datatype;
use VampireEnergy\Ocpp\V16\Enums\Location;
use VampireEnergy\Ocpp\V16\Enums\Measurand;
use VampireEnergy\Ocpp\V16\Enums\Phase;
use VampireEnergy\Ocpp\V16\Enums\ReadingContext;
use VampireEnergy\Ocpp\V16\Enums\UnitOfMeasure;
use VampireEnergy\Ocpp\V16\Enums\ValueFormat;

class SampledValue extends Datatype
{
    public string $value;

    public ?ReadingContext $context = null;

    public ?ValueFormat $format = null;

    public ?Measurand $measurand = null;

    public ?Phase $phase = null;

    public ?Location $location = null;

    public ?UnitOfMeasure $unit = null;

    public function __construct(
        string $value,
        ?ReadingContext $context = null,
        ?ValueFormat $format = null,
        ?Measurand $measurand = null,
        ?Phase $phase = null,
        ?Location $location = null,
        ?UnitOfMeasure $unit = null,
    ) {
        $this->value = $value;
        $this->context = $context;
        $this->format = $format;
        $this->measurand = $measurand;
        $this->phase = $phase;
        $this->location = $location;
        $this->unit = $unit;
    }
}
