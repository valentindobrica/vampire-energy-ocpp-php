<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V16\Calls;

use VampireEnergy\Ocpp\Messages\Call;
use VampireEnergy\Ocpp\V16\Enums\MessageTrigger;

class ExtendedTriggerMessage extends Call
{
    public MessageTrigger $requestedMessage;

    public ?int $connectorId = null;

    public function __construct(MessageTrigger $requestedMessage, ?int $connectorId = null, ?string $uniqueId = null)
    {
        parent::__construct($uniqueId);

        $this->requestedMessage = $requestedMessage;
        $this->connectorId = $connectorId;
    }
}
