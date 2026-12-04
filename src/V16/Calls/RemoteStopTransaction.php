<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V16\Calls;

use VampireEnergy\Ocpp\Messages\Call;

class RemoteStopTransaction extends Call
{
    public int $transactionId;

    public function __construct(int $transactionId, ?string $uniqueId = null)
    {
        parent::__construct($uniqueId);

        $this->transactionId = $transactionId;
    }
}
