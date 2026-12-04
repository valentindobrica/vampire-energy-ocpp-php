<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\Exceptions;

use VampireEnergy\Ocpp\Messages\CallError;

class InternalError extends CallError
{
    public string $errorCode = 'InternalError';

    public string $errorDescription = 'An internal error occurred and the receiver was not able to process the requested Action successfully';
}
