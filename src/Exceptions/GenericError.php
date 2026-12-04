<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\Exceptions;

use VampireEnergy\Ocpp\Messages\CallError;

class GenericError extends CallError
{
    public string $errorCode = 'GenericError';

    public string $errorDescription = 'Any other error not covered by the previous ones';
}
