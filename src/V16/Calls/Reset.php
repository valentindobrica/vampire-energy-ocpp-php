<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V16\Calls;

use VampireEnergy\Ocpp\Messages\Call;
use VampireEnergy\Ocpp\V16\Enums\ResetType;

class Reset extends Call
{
    public ResetType $type;

    public function __construct(ResetType $type, ?string $uniqueId = null)
    {
        parent::__construct($uniqueId);

        $this->type = $type;
    }
}
