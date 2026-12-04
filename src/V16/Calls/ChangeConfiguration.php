<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V16\Calls;

use VampireEnergy\Ocpp\Messages\Call;

class ChangeConfiguration extends Call
{
    public string $key;

    public string $value;

    public function __construct(string $key, string $value, ?string $uniqueId = null)
    {
        parent::__construct($uniqueId);

        $this->key = $key;
        $this->value = $value;
    }
}
