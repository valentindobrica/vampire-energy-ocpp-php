<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V16\Calls;

use VampireEnergy\Ocpp\Messages\Call;

class Authorize extends Call
{
    public string $idTag;

    public function __construct(string $idTag, ?string $uniqueId = null)
    {
        parent::__construct($uniqueId);

        $this->idTag = $idTag;
    }
}
