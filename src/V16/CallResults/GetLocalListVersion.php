<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V16\CallResults;

use VampireEnergy\Ocpp\Messages\CallResult;

class GetLocalListVersion extends CallResult
{
    public int $listVersion;

    public function __construct(string $uniqueId, int $listVersion)
    {
        parent::__construct($uniqueId);

        $this->listVersion = $listVersion;
    }
}
