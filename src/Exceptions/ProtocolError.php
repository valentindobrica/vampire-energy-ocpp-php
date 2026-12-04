<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\Exceptions;

use VampireEnergy\Ocpp\Messages\CallError;

class ProtocolError extends CallError
{
    public string $errorCode = 'ProtocolError';

    public string $errorDescription = 'Payload for Action is incomplete';
}
