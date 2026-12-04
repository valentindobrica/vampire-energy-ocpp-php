<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V16\Calls;

use VampireEnergy\Ocpp\Messages\Call;
use VampireEnergy\Ocpp\V16\Enums\CertificateUse;

class InstallCertificate extends Call
{
    public CertificateUse $certificateType;

    public string $certificate;

    public function __construct(CertificateUse $certificateType, string $certificate, ?string $uniqueId = null)
    {
        parent::__construct($uniqueId);

        $this->certificateType = $certificateType;
        $this->certificate = $certificate;
    }
}
