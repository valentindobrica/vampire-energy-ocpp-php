<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V21\CallResults;

use VampireEnergy\Ocpp\Messages\CallResult;
use VampireEnergy\Ocpp\V21\Datatypes\StatusInfoType;
use VampireEnergy\Ocpp\V21\Enums\RequestStartStopStatus;

class RequestStartTransaction extends CallResult
{
    /**
     * Status indicating whether the Charging Station accepts the request to start a transaction.
     */
    public RequestStartStopStatus $status;

    /**
     * Element providing more information about the status.
     */
    public ?StatusInfoType $statusInfo = null;

    /**
     * When the transaction was already started by the Charging Station before the RequestStartTransactionRequest was received, for example: cable plugged in first. This contains the transactionId of the already started transaction.
     */
    public ?string $transactionId = null;

    /**
     * This class does not get 'AdditionalProperties = false' in the schema generation, so it can be extended with arbitrary JSON properties to allow adding custom data.
     */
    public ?object $customData = null;

    public function __construct(
        string $uniqueId,
        RequestStartStopStatus $status,
        ?StatusInfoType $statusInfo = null,
        ?string $transactionId = null,
        ?object $customData = null,
    ) {
        parent::__construct($uniqueId);

        $this->status = $status;
        $this->statusInfo = $statusInfo;
        $this->transactionId = $transactionId;
        $this->customData = $customData;
    }
}
