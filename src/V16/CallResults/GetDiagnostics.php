<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V16\CallResults;

use VampireEnergy\Ocpp\Messages\CallResult;

class GetDiagnostics extends CallResult
{
    public ?string $fileName = null;

    public function __construct(string $uniqueId, ?string $fileName = null)
    {
        parent::__construct($uniqueId);

        $this->fileName = $fileName;
    }
}
