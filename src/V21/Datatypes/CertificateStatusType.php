<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V21\Datatypes;

use VampireEnergy\Ocpp\Datatype;
use VampireEnergy\Ocpp\V21\Enums\CertificateStatus;
use VampireEnergy\Ocpp\V21\Enums\CertificateStatusSource;

class CertificateStatusType extends Datatype
{
    public CertificateHashDataType $certificateHashData;

    /**
     * Source of status: OCSP, CRL
     */
    public CertificateStatusSource $source;

    /**
     * Status of certificate: good, revoked or unknown.
     */
    public CertificateStatus $status;

    public string $nextUpdate;

    /**
     * This class does not get 'AdditionalProperties = false' in the schema generation, so it can be extended with arbitrary JSON properties to allow adding custom data.
     */
    public ?object $customData = null;

    public function __construct(
        CertificateHashDataType $certificateHashData,
        CertificateStatusSource $source,
        CertificateStatus $status,
        string $nextUpdate,
        ?object $customData = null,
    ) {
        $this->certificateHashData = $certificateHashData;
        $this->source = $source;
        $this->status = $status;
        $this->nextUpdate = $nextUpdate;
        $this->customData = $customData;
    }
}
