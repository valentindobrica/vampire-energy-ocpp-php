<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V16\CallResults;

use VampireEnergy\Ocpp\Messages\CallResult;
use VampireEnergy\Ocpp\V16\Enums\ClearCacheStatus;

class ClearCache extends CallResult
{
    public ClearCacheStatus $status;

    public function __construct(string $uniqueId, ClearCacheStatus $status)
    {
        parent::__construct($uniqueId);

        $this->status = $status;
    }
}
