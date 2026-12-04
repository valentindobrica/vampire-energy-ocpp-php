<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V16\CallResults;

use VampireEnergy\Ocpp\Messages\CallResult;
use VampireEnergy\Ocpp\V16\Enums\DataTransferStatus;

class DataTransfer extends CallResult
{
    public DataTransferStatus $status;

    public ?string $data = null;

    public function __construct(string $uniqueId, DataTransferStatus $status, ?string $data = null)
    {
        parent::__construct($uniqueId);

        $this->status = $status;
        $this->data = $data;
    }
}
