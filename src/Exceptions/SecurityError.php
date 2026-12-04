<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\Exceptions;

use VampireEnergy\Ocpp\Messages\CallError;

class SecurityError extends CallError
{
    public string $errorCode = 'SecurityError';

    public string $errorDescription = 'During the processing of Action a security issue occurred preventing receiver from completing the Action successfully';
}
