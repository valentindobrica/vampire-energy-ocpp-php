<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\Messages;

abstract class Message
{
    public int $messageTypeID;

    public string $uniqueId;

    public function getPayload(): object
    {
        $payload = (array) $this;
        // Optional properties default to null; no OCPP schema allows null, so
        // null means "absent" and is left out of the payload.
        $payload = array_filter($payload, fn (mixed $value, int|string $key): bool => ! in_array($key, ['messageTypeID', 'uniqueId'], true) && $value !== null, ARRAY_FILTER_USE_BOTH);

        return (object) $payload;
    }

    public function getUniqueId(): string
    {
        return $this->uniqueId;
    }
}
