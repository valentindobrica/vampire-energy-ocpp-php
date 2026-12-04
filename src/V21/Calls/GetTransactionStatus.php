<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V21\Calls;

use VampireEnergy\Ocpp\Messages\Call;

class GetTransactionStatus extends Call
{
    /**
     * The Id of the transaction for which the status is requested.
     */
    public ?string $transactionId = null;

    /**
     * This class does not get 'AdditionalProperties = false' in the schema generation, so it can be extended with arbitrary JSON properties to allow adding custom data.
     */
    public ?object $customData = null;

    public function __construct(?string $transactionId = null, ?object $customData = null, ?string $uniqueId = null)
    {
        parent::__construct($uniqueId);

        $this->transactionId = $transactionId;
        $this->customData = $customData;
    }
}
