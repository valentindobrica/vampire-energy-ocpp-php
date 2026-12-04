<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\Support;

use VampireEnergy\Ocpp\Exceptions\FormatViolationError;
use VampireEnergy\Ocpp\InvalidMessageException;
use VampireEnergy\Ocpp\Messages\MessageTypeId;

/**
 * The parts of a received CALL [2, UniqueId, action, payload], SEND [6, UniqueId, action, payload]
 * or CALLRESULT [3, UniqueId, payload], as decoded JSON (json_decode(..., true)).
 *
 * @internal
 */
final readonly class Frame
{
    /**
     * @param  string  $action  '' for a CALLRESULT, which does not name its action.
     * @param  array<mixed>  $payload
     */
    private function __construct(
        public MessageTypeId $type,
        public string $uniqueId,
        public string $action,
        public array $payload,
    ) {}

    /**
     * @param  array<mixed>  $message
     * @param  list<MessageTypeId>  $types  The message types expected.
     *
     * @throws InvalidMessageException
     */
    public static function read(array $message, array $types): self
    {
        $uniqueId = Value::toString($message[1] ?? null);
        if ($uniqueId === null) {
            throw self::invalid('', 'The message id must be a string, '.Value::describe($message[1] ?? null).' given');
        }

        $type = MessageTypeId::tryFromInt($message[0] ?? null);
        if (! $type instanceof MessageTypeId || ! in_array($type, $types, true)) {
            $names = array_map(static fn (MessageTypeId $type): string => "{$type->value} ({$type->name})", $types);
            $expected = count($names) > 1 ? implode(', ', array_slice($names, 0, -1)).' or '.end($names) : $names[0];

            throw self::invalid($uniqueId, "The message type must be {$expected}, ".Value::describe($message[0] ?? null).' given');
        }

        $action = '';
        if ($type !== MessageTypeId::CallResult) {
            $action = Value::toString($message[2] ?? null) ?? '';
            if ($action === '') {
                throw self::invalid($uniqueId, 'The action must be a non-empty string, '.Value::describe($message[2] ?? null).' given');
            }
        }

        $payload = $message[$type === MessageTypeId::CallResult ? 2 : 3] ?? [];
        if (! is_array($payload)) {
            throw self::invalid($uniqueId, 'The payload must be an object, '.get_debug_type($payload).' given');
        }

        return new self($type, $uniqueId, $action, $payload);
    }

    private static function invalid(string $uniqueId, string $detail): InvalidMessageException
    {
        return new InvalidMessageException(new FormatViolationError($uniqueId, errorDetails: [$detail]));
    }
}
