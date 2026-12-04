<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V16\CallResults;

use VampireEnergy\Ocpp\Messages\CallResult;
use VampireEnergy\Ocpp\V16\Enums\CertificateSignedStatus;

class CertificateSigned extends CallResult
{
    public CertificateSignedStatus $status;

    public function __construct(string $uniqueId, CertificateSignedStatus $status)
    {
        parent::__construct($uniqueId);

        $this->status = $status;
    }
}
