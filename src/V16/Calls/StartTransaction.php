<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V16\Calls;

use VampireEnergy\Ocpp\Messages\Call;

class StartTransaction extends Call
{
    public int $connectorId;

    public string $idTag;

    public int $meterStart;

    public ?int $reservationId = null;

    public string $timestamp;

    public function __construct(
        int $connectorId,
        string $idTag,
        int $meterStart,
        string $timestamp,
        ?int $reservationId = null,
        ?string $uniqueId = null,
    ) {
        parent::__construct($uniqueId);

        $this->connectorId = $connectorId;
        $this->idTag = $idTag;
        $this->meterStart = $meterStart;
        $this->reservationId = $reservationId;
        $this->timestamp = $timestamp;
    }
}
