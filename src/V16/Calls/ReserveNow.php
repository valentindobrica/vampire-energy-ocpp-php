<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V16\Calls;

use VampireEnergy\Ocpp\Messages\Call;

class ReserveNow extends Call
{
    public int $connectorId;

    public string $expiryDate;

    public string $idTag;

    public ?string $parentIdTag = null;

    public int $reservationId;

    public function __construct(
        int $connectorId,
        string $expiryDate,
        string $idTag,
        int $reservationId,
        ?string $parentIdTag = null,
        ?string $uniqueId = null,
    ) {
        parent::__construct($uniqueId);

        $this->connectorId = $connectorId;
        $this->expiryDate = $expiryDate;
        $this->idTag = $idTag;
        $this->parentIdTag = $parentIdTag;
        $this->reservationId = $reservationId;
    }
}
