<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V16\CallResults;

use VampireEnergy\Ocpp\Messages\CallResult;
use VampireEnergy\Ocpp\V16\Datatypes\IdTagInfo;

class StopTransaction extends CallResult
{
    public ?IdTagInfo $idTagInfo = null;

    public function __construct(string $uniqueId, ?IdTagInfo $idTagInfo = null)
    {
        parent::__construct($uniqueId);

        $this->idTagInfo = $idTagInfo;
    }
}
