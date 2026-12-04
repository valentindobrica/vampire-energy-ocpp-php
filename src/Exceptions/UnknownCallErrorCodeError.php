<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\Exceptions;

use VampireEnergy\Ocpp\Messages\CallError;

// Raised when a CALLERROR is received with unknown error code.
class UnknownCallErrorCodeError extends CallError {}
