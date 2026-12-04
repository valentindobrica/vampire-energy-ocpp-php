<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V21\Calls;

use VampireEnergy\Ocpp\Messages\Call;

class UsePriorityCharging extends Call
{
    /**
     * The transaction for which priority charging is requested.
     */
    public string $transactionId;

    /**
     * True to request priority charging.
     * False to request stopping priority charging.
     */
    public bool $activate;

    /**
     * This class does not get 'AdditionalProperties = false' in the schema generation, so it can be extended with arbitrary JSON properties to allow adding custom data.
     */
    public ?object $customData = null;

    public function __construct(
        string $transactionId,
        bool $activate,
        ?object $customData = null,
        ?string $uniqueId = null,
    ) {
        parent::__construct($uniqueId);

        $this->transactionId = $transactionId;
        $this->activate = $activate;
        $this->customData = $customData;
    }
}
