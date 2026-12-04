<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V16\Calls;

use VampireEnergy\Ocpp\Messages\Call;

class CertificateSigned extends Call
{
    public string $certificateChain;

    public function __construct(string $certificateChain, ?string $uniqueId = null)
    {
        parent::__construct($uniqueId);

        $this->certificateChain = $certificateChain;
    }
}
