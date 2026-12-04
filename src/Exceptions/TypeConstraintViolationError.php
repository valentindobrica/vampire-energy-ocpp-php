<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\Exceptions;

use VampireEnergy\Ocpp\Messages\CallError;

class TypeConstraintViolationError extends CallError
{
    public string $errorCode = 'TypeConstraintViolation';

    public string $errorDescription = 'Payload for Action is syntactically correct but at least one of the fields violates data type constraints (e.g. “somestring”: 12)';
}
