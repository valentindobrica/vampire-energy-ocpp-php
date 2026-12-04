<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V16\Calls;

use VampireEnergy\Ocpp\Messages\Call;

class SecurityEventNotification extends Call
{
    public string $type;

    public string $timestamp;

    public ?string $techInfo = null;

    public function __construct(string $type, string $timestamp, ?string $techInfo = null, ?string $uniqueId = null)
    {
        parent::__construct($uniqueId);

        $this->type = $type;
        $this->timestamp = $timestamp;
        $this->techInfo = $techInfo;
    }
}
