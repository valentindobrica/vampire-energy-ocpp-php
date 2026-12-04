<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V16\CallResults;

use VampireEnergy\Ocpp\Attributes\ListOf;
use VampireEnergy\Ocpp\Messages\CallResult;
use VampireEnergy\Ocpp\V16\Datatypes\CertificateHashDataType;
use VampireEnergy\Ocpp\V16\Enums\GetInstalledCertificateStatus;

class GetInstalledCertificateIds extends CallResult
{
    /**
     * @var list<CertificateHashDataType>|null
     */
    #[ListOf(CertificateHashDataType::class)]
    public ?array $certificateHashData = null;

    public GetInstalledCertificateStatus $status;

    /**
     * @param  list<CertificateHashDataType>|null  $certificateHashData
     */
    public function __construct(
        string $uniqueId,
        GetInstalledCertificateStatus $status,
        ?array $certificateHashData = null,
    ) {
        parent::__construct($uniqueId);

        $this->certificateHashData = $certificateHashData;
        $this->status = $status;
    }
}
