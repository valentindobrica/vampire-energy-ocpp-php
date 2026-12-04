<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V16\CallResults;

use VampireEnergy\Ocpp\Messages\CallResult;
use VampireEnergy\Ocpp\V16\Enums\DeleteCertificateStatus;

class DeleteCertificate extends CallResult
{
    public DeleteCertificateStatus $status;

    public function __construct(string $uniqueId, DeleteCertificateStatus $status)
    {
        parent::__construct($uniqueId);

        $this->status = $status;
    }
}
