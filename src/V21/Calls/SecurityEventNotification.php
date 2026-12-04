<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V21\Calls;

use VampireEnergy\Ocpp\Messages\Call;

class SecurityEventNotification extends Call
{
    /**
     * Type of the security event. This value should be taken from the Security events list.
     */
    public string $type;

    /**
     * Date and time at which the event occurred.
     */
    public string $timestamp;

    /**
     * Additional information about the occurred security event.
     */
    public ?string $techInfo = null;

    /**
     * This class does not get 'AdditionalProperties = false' in the schema generation, so it can be extended with arbitrary JSON properties to allow adding custom data.
     */
    public ?object $customData = null;

    public function __construct(
        string $type,
        string $timestamp,
        ?string $techInfo = null,
        ?object $customData = null,
        ?string $uniqueId = null,
    ) {
        parent::__construct($uniqueId);

        $this->type = $type;
        $this->timestamp = $timestamp;
        $this->techInfo = $techInfo;
        $this->customData = $customData;
    }
}
