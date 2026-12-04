<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V201\CallResults;

use VampireEnergy\Ocpp\Messages\CallResult;

class GetTransactionStatus extends CallResult
{
    /**
     * This class does not get 'AdditionalProperties = false' in the schema generation, so it can be extended with arbitrary JSON properties to allow adding custom data.
     */
    public ?object $customData = null;

    /**
     * Whether the transaction is still ongoing.
     */
    public ?bool $ongoingIndicator = null;

    /**
     * Whether there are still message to be delivered.
     */
    public bool $messagesInQueue;

    public function __construct(
        string $uniqueId,
        bool $messagesInQueue,
        ?object $customData = null,
        ?bool $ongoingIndicator = null,
    ) {
        parent::__construct($uniqueId);

        $this->customData = $customData;
        $this->ongoingIndicator = $ongoingIndicator;
        $this->messagesInQueue = $messagesInQueue;
    }
}
