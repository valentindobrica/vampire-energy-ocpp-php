<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\Support;

use BackedEnum;
use LogicException;
use ReflectionClass;
use ReflectionNamedType;
use ReflectionProperty;
use TypeError;
use VampireEnergy\Ocpp\Attributes\ListOf;
use VampireEnergy\Ocpp\Datatype;
use VampireEnergy\Ocpp\Exceptions\FormatViolationError;
use VampireEnergy\Ocpp\Exceptions\ProtocolError;
use VampireEnergy\Ocpp\Exceptions\TypeConstraintViolationError;
use VampireEnergy\Ocpp\InvalidMessageException;
use VampireEnergy\Ocpp\Messages\CallError;

/**
 * Creates messages and Datatypes from decoded JSON (json_decode(..., true)) without calling their
 * constructors, and converts each value to the type of its property:
 * - an object to its Datatype class, and a list of objects to a list of Datatypes (#[ListOf]),
 * - a value to its enum case, and a list of values to a list of cases (#[ListOf]),
 * - an object to a stdClass for a free-form `object` property (e.g. customData).
 *
 * Keys that match no property are ignored. A value of the wrong type, an unknown enum value or a
 * missing required property throws an InvalidMessageException, so the object is always complete.
 *
 * @internal
 */
final class Hydrator
{
    /** Properties of the message envelope, which the payload does not set. */
    private const array ENVELOPE = ['messageTypeID', 'uniqueId'];

    /**
     * @template T of object
     *
     * @param  class-string<T>  $class
     * @param  array<mixed>  $data
     * @param  string  $uniqueId  The UniqueId of the message, for the CallError of an invalid payload.
     * @param  string  $path  Where $data is in the payload, e.g. "idTagInfo" ('' at the root).
     * @return T
     *
     * @throws InvalidMessageException
     */
    public static function hydrate(string $class, array $data, string $uniqueId, string $path = ''): object
    {
        $reflection = new ReflectionClass($class);
        if ($reflection->isAbstract()) {
            throw new LogicException("Cannot create an instance of the abstract class {$class}, use one of its subclasses.");
        }

        $instance = $reflection->newInstanceWithoutConstructor();

        foreach ($reflection->getProperties(ReflectionProperty::IS_PUBLIC) as $property) {
            $name = $property->getName();
            if ($property->isStatic() || in_array($name, self::ENVELOPE, true)) {
                continue;
            }

            $at = $path === '' ? $name : "{$path}.{$name}";

            if (! array_key_exists($name, $data)) {
                // Optional properties default to null; required ones have no default.
                if (! $property->hasDefaultValue()) {
                    throw self::invalid(ProtocolError::class, $uniqueId, "The property {$at} is required");
                }

                continue;
            }

            $value = self::convert($property, $data[$name], $uniqueId, $at);

            try {
                $instance->{$name} = $value;
            } catch (TypeError $error) {
                throw self::invalid(TypeConstraintViolationError::class, $uniqueId, "The property {$at} must be of type {$property->getType()}, ".get_debug_type($value).' given', $error);
            }
        }

        return $instance;
    }

    /**
     * @throws InvalidMessageException
     */
    private static function convert(ReflectionProperty $property, mixed $value, string $uniqueId, string $path): mixed
    {
        $listOf = $property->getAttributes(ListOf::class)[0] ?? null;
        if ($listOf !== null && is_array($value)) {
            if (! array_is_list($value)) {
                throw self::invalid(TypeConstraintViolationError::class, $uniqueId, "The property {$path} must be a list, object given");
            }

            $class = $listOf->newInstance()->class;

            return array_map(
                static fn (mixed $item, int $index): mixed => self::convertTo($class, $item, $uniqueId, "{$path}[{$index}]"),
                $value,
                array_keys($value),
            );
        }

        $type = $property->getType();
        if (! $type instanceof ReflectionNamedType || $value === null) {
            return $value;
        }

        $name = $type->getName();
        if (is_subclass_of($name, Datatype::class) || is_subclass_of($name, BackedEnum::class)) {
            return self::convertTo($name, $value, $uniqueId, $path);
        }

        return $name === 'object' && is_array($value) ? (object) $value : $value;
    }

    /**
     * A Datatype from an object, or an enum case from its value.
     *
     * @param  class-string<Datatype>|class-string<BackedEnum>  $class
     *
     * @throws InvalidMessageException
     */
    private static function convertTo(string $class, mixed $value, string $uniqueId, string $path): Datatype|BackedEnum
    {
        if ($value instanceof $class) {
            return $value;
        }

        if (is_subclass_of($class, BackedEnum::class)) {
            if (! is_string($value) && ! is_int($value)) {
                throw self::invalid(TypeConstraintViolationError::class, $uniqueId, "The property {$path} must be of type string, ".get_debug_type($value).' given');
            }

            $allowed = implode(', ', array_map(static fn (BackedEnum $case): string => (string) $case->value, $class::cases()));

            return $class::tryFrom($value)
                ?? throw self::invalid(FormatViolationError::class, $uniqueId, "The property {$path} must be one of {$allowed}, \"{$value}\" given");
        }

        // An empty JSON object decodes to [], which is also a list.
        if (! is_array($value) || ($value !== [] && array_is_list($value))) {
            throw self::invalid(TypeConstraintViolationError::class, $uniqueId, "The property {$path} must be an object, ".(is_array($value) ? 'list' : get_debug_type($value)).' given');
        }

        return self::hydrate($class, $value, $uniqueId, $path);
    }

    /**
     * @param  class-string<CallError>  $error
     */
    private static function invalid(string $error, string $uniqueId, string $detail, ?TypeError $previous = null): InvalidMessageException
    {
        return new InvalidMessageException(new $error($uniqueId, errorDetails: [$detail]), $previous);
    }
}
