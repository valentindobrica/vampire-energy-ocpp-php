<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V16\Calls;

use VampireEnergy\Ocpp\Messages\Call;

class UnlockConnector extends Call
{
    public int $connectorId;

    public function __construct(int $connectorId, ?string $uniqueId = null)
    {
        parent::__construct($uniqueId);

        $this->connectorId = $connectorId;
    }
}
