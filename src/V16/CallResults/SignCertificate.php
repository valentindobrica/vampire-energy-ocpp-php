<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V16\CallResults;

use VampireEnergy\Ocpp\Messages\CallResult;
use VampireEnergy\Ocpp\V16\Enums\GenericStatus;

class SignCertificate extends CallResult
{
    public GenericStatus $status;

    public function __construct(string $uniqueId, GenericStatus $status)
    {
        parent::__construct($uniqueId);

        $this->status = $status;
    }
}
