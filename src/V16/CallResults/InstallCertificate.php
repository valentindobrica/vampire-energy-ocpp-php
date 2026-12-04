<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V16\CallResults;

use VampireEnergy\Ocpp\Messages\CallResult;
use VampireEnergy\Ocpp\V16\Enums\InstallCertificateStatus;

class InstallCertificate extends CallResult
{
    public InstallCertificateStatus $status;

    public function __construct(string $uniqueId, InstallCertificateStatus $status)
    {
        parent::__construct($uniqueId);

        $this->status = $status;
    }
}
