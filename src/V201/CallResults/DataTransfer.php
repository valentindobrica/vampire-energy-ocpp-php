<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V201\CallResults;

use VampireEnergy\Ocpp\Messages\CallResult;
use VampireEnergy\Ocpp\V201\Datatypes\StatusInfoType;
use VampireEnergy\Ocpp\V201\Enums\DataTransferStatus;

class DataTransfer extends CallResult
{
    /**
     * This class does not get 'AdditionalProperties = false' in the schema generation, so it can be extended with arbitrary JSON properties to allow adding custom data.
     */
    public ?object $customData = null;

    /**
     * This indicates the success or failure of the data transfer.
     */
    public DataTransferStatus $status;

    /**
     * Element providing more information about the status.
     */
    public ?StatusInfoType $statusInfo = null;

    public mixed $data = null;

    public function __construct(
        string $uniqueId,
        DataTransferStatus $status,
        ?object $customData = null,
        ?StatusInfoType $statusInfo = null,
        mixed $data = null,
    ) {
        parent::__construct($uniqueId);

        $this->customData = $customData;
        $this->status = $status;
        $this->statusInfo = $statusInfo;
        $this->data = $data;
    }
}
