<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\Messages;

use InvalidArgumentException;
use VampireEnergy\Ocpp\InvalidMessageException;
use VampireEnergy\Ocpp\Support\Frame;
use VampireEnergy\Ocpp\Support\Hydrator;
use VampireEnergy\Ocpp\Version;

/**
 * A CALLRESULT message: [3, UniqueId, payload]. The generated subclasses (e.g.
 * VampireEnergy\Ocpp\V16\CallResults\BootNotification) take the UniqueId of the Call
 * they answer, then their payload, as constructor arguments.
 */
abstract class CallResult extends Message
{
    public int $messageTypeID = MessageTypeId::CallResult->value;

    /**
     * @param  string  $uniqueId  The UniqueId of the Call this answers.
     */
    public function __construct(string $uniqueId)
    {
        $this->uniqueId = $uniqueId;
    }

    /**
     * Create a CallResult of the class this is called on from its payload (decoded JSON), e.g.
     * BootNotification::fromPayload($uniqueId, $payload): nested objects become their Datatype
     * classes and enum values their cases.
     *
     * @param  string  $uniqueId  The UniqueId of the Call this answers.
     * @param  array<mixed>  $payload
     *
     * @throws InvalidMessageException A value has the wrong type or a required field is missing.
     */
    public static function fromPayload(string $uniqueId, array $payload): static
    {
        $result = Hydrator::hydrate(static::class, $payload, $uniqueId);
        $result->uniqueId = $uniqueId;

        return $result;
    }

    /**
     * Create a CallResult from a received OCPP message, e.g. [3, "19223201", {...}], without
     * checking its JSON schema (MessageParser::parse() does).
     *
     * A CALLRESULT does not name its action: pass the action of the Call it answers,
     * which you know from the UniqueId of the Call you sent.
     *
     * @param  array<mixed>  $message  The decoded message [messageTypeID, UniqueId, payload]
     * @param  string  $action  The action of the Call this answers, e.g. "BootNotification"
     *
     * @throws InvalidMessageException The message is not a CALLRESULT, or its payload does not fit the class.
     * @throws InvalidArgumentException $action has no CallResult of the class this is called on.
     */
    public static function fromArray(array $message, string $action, Version $version): static
    {
        $frame = Frame::read($message, [MessageTypeId::CallResult]);
        $class = $version->namespace().'\\CallResults\\'.$action;

        if (! is_a($class, static::class, true)) {
            throw new InvalidArgumentException('No '.static::class." for the action {$action} in {$version->value}");
        }

        return $class::fromPayload($frame->uniqueId, $frame->payload);
    }

    /**
     * @return array{int, string, object}
     */
    public function toArray(): array
    {
        return [
            $this->messageTypeID,
            $this->uniqueId,
            $this->getPayload(),
        ];
    }
}
