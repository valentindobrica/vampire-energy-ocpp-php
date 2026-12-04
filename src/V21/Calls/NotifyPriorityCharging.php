<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V21\Calls;

use VampireEnergy\Ocpp\Messages\Call;

class NotifyPriorityCharging extends Call
{
    /**
     * The transaction for which priority charging is requested.
     */
    public string $transactionId;

    /**
     * True if priority charging was activated. False if it has stopped using the priority charging profile.
     */
    public bool $activated;

    /**
     * This class does not get 'AdditionalProperties = false' in the schema generation, so it can be extended with arbitrary JSON properties to allow adding custom data.
     */
    public ?object $customData = null;

    public function __construct(
        string $transactionId,
        bool $activated,
        ?object $customData = null,
        ?string $uniqueId = null,
    ) {
        parent::__construct($uniqueId);

        $this->transactionId = $transactionId;
        $this->activated = $activated;
        $this->customData = $customData;
    }
}
