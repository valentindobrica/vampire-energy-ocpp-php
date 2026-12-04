<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp;

use InvalidArgumentException;
use VampireEnergy\Ocpp\Messages\Call;
use VampireEnergy\Ocpp\Messages\CallError;
use VampireEnergy\Ocpp\Messages\CallResult;
use VampireEnergy\Ocpp\Messages\MessageTypeId;

/**
 * Reads received OCPP messages.
 */
final class MessageParser
{
    /**
     * Check a received message against OCPP, then create its object: a Call (or OCPP 2.1 Send) of
     * the class of its action, a CallResult, or a CallError (any of its subclasses). Every required
     * field of the object is set, and has the type of its property.
     *
     * @param  array<mixed>  $message  The message, decoded with json_decode($text, true), e.g.
     *                                 [2, "19223201", "BootNotification", {...}].
     * @param  string|null  $action  For a CALLRESULT [3, UniqueId, payload], which does not name its
     *                               action: the action of the Call it answers.
     *
     * @throws InvalidMessageException The message breaks OCPP; its $error is the CallError to answer with.
     * @throws InvalidArgumentException A CALLRESULT without $action, or with an action the version has no CallResult for.
     */
    public static function parse(array $message, Version $version, ?string $action = null): Call|CallResult|CallError
    {
        JsonSchemaValidator::validate($message, $version, $action);

        return match (MessageTypeId::tryFromInt($message[0] ?? null)) {
            MessageTypeId::CallResult => CallResult::fromArray($message, (string) $action, $version),
            MessageTypeId::CallError, MessageTypeId::CallResultError => CallError::fromArray($message),
            default => Call::fromArray($message, $version),
        };
    }
}
