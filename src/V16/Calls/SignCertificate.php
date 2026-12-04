<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V16\Calls;

use VampireEnergy\Ocpp\Messages\Call;

class SignCertificate extends Call
{
    public string $csr;

    public function __construct(string $csr, ?string $uniqueId = null)
    {
        parent::__construct($uniqueId);

        $this->csr = $csr;
    }
}
