<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V21\CallResults;

use VampireEnergy\Ocpp\Messages\CallResult;
use VampireEnergy\Ocpp\V21\Datatypes\AddressType;
use VampireEnergy\Ocpp\V21\Datatypes\StatusInfoType;
use VampireEnergy\Ocpp\V21\Enums\GenericStatus;

class VatNumberValidation extends CallResult
{
    /**
     * *(2.1)* A generic address format.
     */
    public ?AddressType $company = null;

    /**
     * Element providing more information about the status.
     */
    public ?StatusInfoType $statusInfo = null;

    /**
     * VAT number that was requested.
     */
    public string $vatNumber;

    /**
     * EVSE id for which check was requested.
     */
    public ?int $evseId = null;

    /**
     * Result of operation.
     */
    public GenericStatus $status;

    /**
     * This class does not get 'AdditionalProperties = false' in the schema generation, so it can be extended with arbitrary JSON properties to allow adding custom data.
     */
    public ?object $customData = null;

    public function __construct(
        string $uniqueId,
        string $vatNumber,
        GenericStatus $status,
        ?AddressType $company = null,
        ?StatusInfoType $statusInfo = null,
        ?int $evseId = null,
        ?object $customData = null,
    ) {
        parent::__construct($uniqueId);

        $this->company = $company;
        $this->statusInfo = $statusInfo;
        $this->vatNumber = $vatNumber;
        $this->evseId = $evseId;
        $this->status = $status;
        $this->customData = $customData;
    }
}
