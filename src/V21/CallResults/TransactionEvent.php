<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V21\CallResults;

use VampireEnergy\Ocpp\Attributes\ListOf;
use VampireEnergy\Ocpp\Messages\CallResult;
use VampireEnergy\Ocpp\V21\Datatypes\IdTokenInfoType;
use VampireEnergy\Ocpp\V21\Datatypes\MessageContentType;
use VampireEnergy\Ocpp\V21\Datatypes\TransactionLimitType;

class TransactionEvent extends CallResult
{
    /**
     * When _eventType_ of TransactionEventRequest is Updated, then this value contains the running cost. When _eventType_ of TransactionEventRequest is Ended, then this contains the final total cost of this transaction, including taxes, in the currency configured with the Configuration Variable: Currency. Absence of this value does not imply that the transaction was free. To indicate a free transaction, the CSMS SHALL send a value of 0.00.
     */
    public ?float $totalCost = null;

    /**
     * Priority from a business point of view. Default priority is 0, The range is from -9 to 9. Higher values indicate a higher priority. The chargingPriority in <<transactioneventresponse,TransactionEventResponse>> is temporarily, so it may not be set in the <<cmn_idtokeninfotype,IdTokenInfoType>> afterwards. Also the chargingPriority in <<transactioneventresponse,TransactionEventResponse>> has a higher priority than the one in <<cmn_idtokeninfotype,IdTokenInfoType>>.
     */
    public ?int $chargingPriority = null;

    /**
     * Contains status information about an identifier.
     * It is advised to not stop charging for a token that expires during charging, as ExpiryDate is only used for caching purposes. If ExpiryDate is not given, the status has no end date.
     */
    public ?IdTokenInfoType $idTokenInfo = null;

    /**
     * Cost, energy, time or SoC limit for a transaction.
     */
    public ?TransactionLimitType $transactionLimit = null;

    /**
     * Contains message details, for a message to be displayed on a Charging Station.
     */
    public ?MessageContentType $updatedPersonalMessage = null;

    /**
     * @var list<MessageContentType>|null
     */
    #[ListOf(MessageContentType::class)]
    public ?array $updatedPersonalMessageExtra = null;

    /**
     * This class does not get 'AdditionalProperties = false' in the schema generation, so it can be extended with arbitrary JSON properties to allow adding custom data.
     */
    public ?object $customData = null;

    /**
     * @param  list<MessageContentType>|null  $updatedPersonalMessageExtra
     */
    public function __construct(
        string $uniqueId,
        ?float $totalCost = null,
        ?int $chargingPriority = null,
        ?IdTokenInfoType $idTokenInfo = null,
        ?TransactionLimitType $transactionLimit = null,
        ?MessageContentType $updatedPersonalMessage = null,
        ?array $updatedPersonalMessageExtra = null,
        ?object $customData = null,
    ) {
        parent::__construct($uniqueId);

        $this->totalCost = $totalCost;
        $this->chargingPriority = $chargingPriority;
        $this->idTokenInfo = $idTokenInfo;
        $this->transactionLimit = $transactionLimit;
        $this->updatedPersonalMessage = $updatedPersonalMessage;
        $this->updatedPersonalMessageExtra = $updatedPersonalMessageExtra;
        $this->customData = $customData;
    }
}
