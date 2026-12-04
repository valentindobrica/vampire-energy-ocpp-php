<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\Messages;

use UnexpectedValueException;
use VampireEnergy\Ocpp\Exceptions\FormationViolationError;
use VampireEnergy\Ocpp\Exceptions\FormatViolationError;
use VampireEnergy\Ocpp\Exceptions\GenericError;
use VampireEnergy\Ocpp\Exceptions\InternalError;
use VampireEnergy\Ocpp\Exceptions\NotImplementedError;
use VampireEnergy\Ocpp\Exceptions\NotSupportedError;
use VampireEnergy\Ocpp\Exceptions\OccurenceConstraintViolationError;
use VampireEnergy\Ocpp\Exceptions\OccurrenceConstraintViolationError;
use VampireEnergy\Ocpp\Exceptions\PropertyConstraintViolationError;
use VampireEnergy\Ocpp\Exceptions\ProtocolError;
use VampireEnergy\Ocpp\Exceptions\SecurityError;
use VampireEnergy\Ocpp\Exceptions\TypeConstraintViolationError;
use VampireEnergy\Ocpp\Exceptions\UnknownCallErrorCodeError;
use VampireEnergy\Ocpp\InvalidMessageException;
use VampireEnergy\Ocpp\Support\Value;

abstract class CallError extends Message
{
    /**
     * Map of OCPP error code strings to their corresponding CallError exception classes.
     *
     * @var array<string, class-string<CallError>>
     */
    private const array ERROR_CODE_MAP = [
        'NotImplemented' => NotImplementedError::class,
        'NotSupported' => NotSupportedError::class,
        'InternalError' => InternalError::class,
        'ProtocolError' => ProtocolError::class,
        'SecurityError' => SecurityError::class,
        'FormatViolation' => FormatViolationError::class,
        'FormationViolation' => FormationViolationError::class,
        'GenericError' => GenericError::class,
        'TypeConstraintViolation' => TypeConstraintViolationError::class,
        'OccurrenceConstraintViolation' => OccurrenceConstraintViolationError::class,
        'OccurenceConstraintViolation' => OccurenceConstraintViolationError::class,
        'PropertyConstraintViolation' => PropertyConstraintViolationError::class,
    ];

    public int $messageTypeID = MessageTypeId::CallError->value;

    public string $errorCode;

    public string $errorDescription = '';

    /**
     * @var array<mixed>
     */
    public array $errorDetails = [];

    /**
     * @param  array<mixed>|null  $errorDetails
     */
    public function __construct(string $uniqueId, ?string $errorCode = null, ?string $errorDescription = null, ?array $errorDetails = null)
    {
        $this->uniqueId = $uniqueId;

        if ($errorCode !== null) {
            $this->errorCode = $errorCode;
        }

        if ($errorDescription !== null) {
            $this->errorDescription = $errorDescription;
        }

        if ($errorDetails !== null) {
            $this->errorDetails = $errorDetails;
        }
    }

    /**
     * Create a CallError object from a raw OCPP message array.
     *
     * Accepts both CALLERROR (4) and, for OCPP 2.1, CALLRESULTERROR (5) messages.
     * The original message type is preserved so toArray() round-trips correctly.
     *
     * @param  array<mixed>  $message  The raw OCPP message [4|5, UniqueId, errorCode, errorDescription, errorDetails]
     *
     * @throws InvalidMessageException The message is not a CALLERROR or CALLRESULTERROR.
     * @throws UnexpectedValueException Called on a subclass, e.g. InternalError::fromArray(), for
     *                                  a message with another error code.
     */
    public static function fromArray(array $message): static
    {
        $uniqueId = Value::toString($message[1] ?? null);
        if ($uniqueId === null) {
            throw new InvalidMessageException(new FormatViolationError('', errorDetails: ['The message id must be a string, '.Value::describe($message[1] ?? null).' given']));
        }

        $type = MessageTypeId::tryFromInt($message[0] ?? null);
        if (! in_array($type, [MessageTypeId::CallError, MessageTypeId::CallResultError], true)) {
            throw new InvalidMessageException(new FormatViolationError($uniqueId, errorDetails: ['The message type must be 4 (CallError) or 5 (CallResultError), '.Value::describe($message[0] ?? null).' given']));
        }

        $errorCode = Value::toString($message[2] ?? null) ?? '';
        $errorDescription = Value::toString($message[3] ?? null) ?? '';
        $errorDetails = $message[4] ?? [];

        $class = self::ERROR_CODE_MAP[$errorCode] ?? UnknownCallErrorCodeError::class;

        $instance = new $class($uniqueId);

        // Called on a subclass (e.g. InternalError::fromArray()), the error code must match that subclass.
        if (! $instance instanceof static) {
            throw new UnexpectedValueException('Expected a '.static::class.", got the error code {$errorCode}");
        }

        $instance->messageTypeID = $type->value;
        $instance->errorCode = $errorCode;
        $instance->errorDescription = $errorDescription;
        $instance->errorDetails = (array) $errorDetails;

        return $instance;
    }

    /**
     * OCPP 2.1 CALLRESULTERROR (5): reports an error while processing a CALLRESULT.
     * Same structure and error codes as a CALLERROR (4).
     */
    public function isCallResultError(): bool
    {
        return $this->messageTypeID === MessageTypeId::CallResultError->value;
    }

    /**
     * @return array{int, string, string, string, object}
     */
    public function toArray(): array
    {
        return [
            $this->messageTypeID,
            $this->uniqueId,
            $this->errorCode,
            $this->errorDescription,
            (object) $this->errorDetails,
        ];
    }
}
