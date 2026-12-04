<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V16\Calls;

use VampireEnergy\Ocpp\Messages\Call;
use VampireEnergy\Ocpp\V16\Enums\DiagnosticsStatus;

class DiagnosticsStatusNotification extends Call
{
    public DiagnosticsStatus $status;

    public function __construct(DiagnosticsStatus $status, ?string $uniqueId = null)
    {
        parent::__construct($uniqueId);

        $this->status = $status;
    }
}
