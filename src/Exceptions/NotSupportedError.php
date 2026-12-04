<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\Exceptions;

use VampireEnergy\Ocpp\Messages\CallError;

class NotSupportedError extends CallError
{
    public string $errorCode = 'NotSupported';

    public string $errorDescription = 'Requested Action is recognized but not supported by the receiver';
}
