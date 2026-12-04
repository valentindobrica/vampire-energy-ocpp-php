<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V16\Calls;

use VampireEnergy\Ocpp\Messages\Call;
use VampireEnergy\Ocpp\V16\Enums\CertificateUse;

class GetInstalledCertificateIds extends Call
{
    public CertificateUse $certificateType;

    public function __construct(CertificateUse $certificateType, ?string $uniqueId = null)
    {
        parent::__construct($uniqueId);

        $this->certificateType = $certificateType;
    }
}
