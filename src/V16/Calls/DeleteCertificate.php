<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V16\Calls;

use VampireEnergy\Ocpp\Messages\Call;
use VampireEnergy\Ocpp\V16\Datatypes\CertificateHashDataType;

class DeleteCertificate extends Call
{
    public CertificateHashDataType $certificateHashData;

    public function __construct(CertificateHashDataType $certificateHashData, ?string $uniqueId = null)
    {
        parent::__construct($uniqueId);

        $this->certificateHashData = $certificateHashData;
    }
}
