<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp;

use JsonSerializable;
use VampireEnergy\Ocpp\Support\Hydrator;

/**
 * Base class of the generated Datatypes (the nested objects of OCPP messages).
 *
 * Build one with its constructor and named arguments, e.g.
 * new IdTagInfo(status: AuthorizationStatus::Accepted), or from decoded JSON with fromArray().
 * Serializes to its set properties only: unset optional properties (null) are omitted,
 * since no OCPP schema allows null.
 */
abstract class Datatype implements JsonSerializable
{
    /**
     * Create a Datatype from decoded JSON (json_decode(..., true)): nested objects become their
     * Datatype classes and enum values their cases.
     *
     * @param  array<mixed>  $data
     *
     * @throws InvalidMessageException A value has the wrong type or a required field is missing;
     *                                 the CallError has an empty UniqueId, since there is no message.
     */
    public static function fromArray(array $data): static
    {
        return Hydrator::hydrate(static::class, $data, '');
    }

    public function jsonSerialize(): object
    {
        return (object) array_filter(
            get_object_vars($this),
            static fn (mixed $value): bool => $value !== null,
        );
    }
}
