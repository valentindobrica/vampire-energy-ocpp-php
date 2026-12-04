<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\Exceptions;

use VampireEnergy\Ocpp\Messages\CallError;

class PropertyConstraintViolationError extends CallError
{
    public string $errorCode = 'PropertyConstraintViolation';

    public string $errorDescription = 'Payload for Action is syntactically correct but at least one of the fields violates property constraints';
}
