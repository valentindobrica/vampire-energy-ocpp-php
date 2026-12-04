<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\Messages;

use Ramsey\Uuid\Uuid;
use ReflectionClass;
use UnexpectedValueException;
use VampireEnergy\Ocpp\Exceptions\NotImplementedError;
use VampireEnergy\Ocpp\InvalidMessageException;
use VampireEnergy\Ocpp\Support\Frame;
use VampireEnergy\Ocpp\Support\Hydrator;
use VampireEnergy\Ocpp\Version;

/**
 * A CALL message: [2, UniqueId, action, payload]. The generated subclasses (e.g.
 * VampireEnergy\Ocpp\V16\Calls\BootNotification) take their payload as constructor
 * arguments, with an optional $uniqueId last.
 */
abstract class Call extends Message
{
    public int $messageTypeID = MessageTypeId::Call->value;

    /**
     * @param  string|null  $uniqueId  The message id; defaults to a new UUID.
     */
    public function __construct(?string $uniqueId = null)
    {
        $this->uniqueId = $uniqueId ?? self::newUniqueId();
    }

    /**
     * Create a Call of the class this is called on from its payload (decoded JSON), e.g.
     * BootNotification::fromPayload($payload): nested objects become their Datatype classes
     * and enum values their cases.
     *
     * @param  array<mixed>  $payload
     * @param  string|null  $uniqueId  The message id; defaults to a new UUID.
     *
     * @throws InvalidMessageException A value has the wrong type or a required field is missing.
     */
    public static function fromPayload(array $payload, ?string $uniqueId = null): static
    {
        $uniqueId ??= self::newUniqueId();
        $call = Hydrator::hydrate(static::class, $payload, $uniqueId);
        $call->uniqueId = $uniqueId;

        return $call;
    }

    /**
     * Create a Call from a received OCPP message, e.g. [2, "19223201", "BootNotification", {...}],
     * without checking its JSON schema (MessageParser::parse() does).
     *
     * Also accepts OCPP 2.1 SEND messages (messageTypeID 6), which resolve to a Send subclass.
     *
     * @param  array<mixed>  $message  The decoded message [messageTypeID, UniqueId, action, payload]
     *
     * @throws InvalidMessageException The message is not a CALL or SEND, its action is unknown
     *                                 (NotImplemented), or its payload does not fit the class.
     * @throws UnexpectedValueException Called on a subclass, e.g. BootNotification::fromArray(),
     *                                  for a message with another action.
     */
    public static function fromArray(array $message, Version $version): static
    {
        $frame = Frame::read($message, [MessageTypeId::Call, MessageTypeId::Send]);
        $class = $version->namespace().'\\Calls\\'.$frame->action;

        // A SEND action is only sent as a SEND (6), and the other actions only as a CALL (2).
        if (! is_a($class, self::class, true) || is_a($class, Send::class, true) !== ($frame->type === MessageTypeId::Send)) {
            throw new InvalidMessageException(new NotImplementedError(
                $frame->uniqueId,
                errorDetails: ["The action {$frame->action} is not a {$frame->type->name} of {$version->value}"],
            ));
        }

        if (! is_a($class, static::class, true)) {
            throw new UnexpectedValueException('Expected a '.static::class.", got the action {$frame->action}");
        }

        return $class::fromPayload($frame->payload, $frame->uniqueId);
    }

    /**
     * The action of this Call, e.g. "BootNotification".
     */
    public function getAction(): string
    {
        return new ReflectionClass($this)->getShortName();
    }

    /**
     * @return array{int, string, string, object}
     */
    public function toArray(): array
    {
        return [
            $this->messageTypeID,
            $this->uniqueId,
            $this->getAction(),
            $this->getPayload(),
        ];
    }

    private static function newUniqueId(): string
    {
        return Uuid::uuid4()->toString();
    }
}
