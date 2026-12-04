<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V21\Datatypes;

use VampireEnergy\Ocpp\Datatype;
use VampireEnergy\Ocpp\V21\Enums\ChargingState;
use VampireEnergy\Ocpp\V21\Enums\OperationMode;
use VampireEnergy\Ocpp\V21\Enums\Reason;

class TransactionType extends Datatype
{
    /**
     * This contains the Id of the transaction.
     */
    public string $transactionId;

    /**
     * Current charging state, is required when state
     * has changed. Omitted when there is no communication between EVSE and EV, because no cable is plugged in.
     */
    public ?ChargingState $chargingState = null;

    /**
     * Contains the total time that energy flowed from EVSE to EV during the transaction (in seconds). Note that timeSpentCharging is smaller or equal to the duration of the transaction.
     */
    public ?int $timeSpentCharging = null;

    /**
     * The _stoppedReason_ is the reason/event that initiated the process of stopping the transaction. It will normally be the user stopping authorization via card (Local or MasterPass) or app (Remote), but it can also be CSMS revoking authorization (DeAuthorized), or disconnecting the EV when TxStopPoint = EVConnected (EVDisconnected). Most other reasons are related to technical faults or energy limitations. +
     * MAY only be omitted when _stoppedReason_ is "Local"
     */
    public ?Reason $stoppedReason = null;

    /**
     * The ID given to remote start request (<<requeststarttransactionrequest, RequestStartTransactionRequest>>. This enables to CSMS to match the started transaction to the given start request.
     */
    public ?int $remoteStartId = null;

    /**
     * *(2.1)* The _operationMode_ that is currently in effect for the transaction.
     */
    public ?OperationMode $operationMode = null;

    /**
     * *(2.1)* Id of tariff in use for transaction
     */
    public ?string $tariffId = null;

    /**
     * Cost, energy, time or SoC limit for a transaction.
     */
    public ?TransactionLimitType $transactionLimit = null;

    /**
     * This class does not get 'AdditionalProperties = false' in the schema generation, so it can be extended with arbitrary JSON properties to allow adding custom data.
     */
    public ?object $customData = null;

    public function __construct(
        string $transactionId,
        ?ChargingState $chargingState = null,
        ?int $timeSpentCharging = null,
        ?Reason $stoppedReason = null,
        ?int $remoteStartId = null,
        ?OperationMode $operationMode = null,
        ?string $tariffId = null,
        ?TransactionLimitType $transactionLimit = null,
        ?object $customData = null,
    ) {
        $this->transactionId = $transactionId;
        $this->chargingState = $chargingState;
        $this->timeSpentCharging = $timeSpentCharging;
        $this->stoppedReason = $stoppedReason;
        $this->remoteStartId = $remoteStartId;
        $this->operationMode = $operationMode;
        $this->tariffId = $tariffId;
        $this->transactionLimit = $transactionLimit;
        $this->customData = $customData;
    }
}
