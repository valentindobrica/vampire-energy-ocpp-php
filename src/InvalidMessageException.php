<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp;

use RuntimeException;
use Throwable;
use VampireEnergy\Ocpp\Messages\CallError;
use VampireEnergy\Ocpp\Support\Value;

/**
 * A message breaks OCPP: its frame, the types of its payload or the JSON schema of its action.
 *
 * $error is the CALLERROR to answer it with, e.g. a ProtocolError for a missing required field,
 * with the UniqueId of the message. The exception message is its code and first detail, e.g.
 * "ProtocolError: The property chargePointModel is required".
 */
final class InvalidMessageException extends RuntimeException
{
    public function __construct(public readonly CallError $error, ?Throwable $previous = null)
    {
        $detail = Value::toString($error->errorDetails[0] ?? null) ?? $error->errorDescription;

        parent::__construct("{$error->errorCode}: {$detail}", 0, $previous);
    }
}
