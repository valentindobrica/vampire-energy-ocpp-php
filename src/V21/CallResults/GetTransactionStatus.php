<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V21\CallResults;

use VampireEnergy\Ocpp\Messages\CallResult;

class GetTransactionStatus extends CallResult
{
    /**
     * Whether the transaction is still ongoing.
     */
    public ?bool $ongoingIndicator = null;

    /**
     * Whether there are still message to be delivered.
     */
    public bool $messagesInQueue;

    /**
     * This class does not get 'AdditionalProperties = false' in the schema generation, so it can be extended with arbitrary JSON properties to allow adding custom data.
     */
    public ?object $customData = null;

    public function __construct(
        string $uniqueId,
        bool $messagesInQueue,
        ?bool $ongoingIndicator = null,
        ?object $customData = null,
    ) {
        parent::__construct($uniqueId);

        $this->ongoingIndicator = $ongoingIndicator;
        $this->messagesInQueue = $messagesInQueue;
        $this->customData = $customData;
    }
}
