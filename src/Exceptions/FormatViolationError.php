<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\Exceptions;

use VampireEnergy\Ocpp\Messages\CallError;

/**
 * Not strict OCPP 1.6 - see FormationViolationError
 * Valid OCPP 2.0.1
 */
class FormatViolationError extends CallError
{
    public string $errorCode = 'FormatViolation';

    public string $errorDescription = 'Payload for Action is syntactically incorrect';
}
