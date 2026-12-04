<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V16\CallResults;

use VampireEnergy\Ocpp\Messages\CallResult;
use VampireEnergy\Ocpp\V16\Datatypes\IdTagInfo;

class StartTransaction extends CallResult
{
    public IdTagInfo $idTagInfo;

    public int $transactionId;

    public function __construct(string $uniqueId, IdTagInfo $idTagInfo, int $transactionId)
    {
        parent::__construct($uniqueId);

        $this->idTagInfo = $idTagInfo;
        $this->transactionId = $transactionId;
    }
}
