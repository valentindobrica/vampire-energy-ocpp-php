<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V16\CallResults;

use VampireEnergy\Ocpp\Messages\CallResult;
use VampireEnergy\Ocpp\V16\Datatypes\ChargingSchedule;
use VampireEnergy\Ocpp\V16\Enums\GetCompositeScheduleStatus;

class GetCompositeSchedule extends CallResult
{
    public GetCompositeScheduleStatus $status;

    public ?int $connectorId = null;

    public ?string $scheduleStart = null;

    public ?ChargingSchedule $chargingSchedule = null;

    public function __construct(
        string $uniqueId,
        GetCompositeScheduleStatus $status,
        ?int $connectorId = null,
        ?string $scheduleStart = null,
        ?ChargingSchedule $chargingSchedule = null,
    ) {
        parent::__construct($uniqueId);

        $this->status = $status;
        $this->connectorId = $connectorId;
        $this->scheduleStart = $scheduleStart;
        $this->chargingSchedule = $chargingSchedule;
    }
}
