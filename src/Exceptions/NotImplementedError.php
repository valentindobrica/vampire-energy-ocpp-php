<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\Exceptions;

use VampireEnergy\Ocpp\Messages\CallError;

class NotImplementedError extends CallError
{
    public string $errorCode = 'NotImplemented';

    public string $errorDescription = 'Requested Action is not known by receiver';
}
