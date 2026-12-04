<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V21\Datatypes;

use VampireEnergy\Ocpp\Attributes\ListOf;
use VampireEnergy\Ocpp\Datatype;
use VampireEnergy\Ocpp\V21\Enums\GetCertificateIdUse;

class CertificateHashDataChainType extends Datatype
{
    public CertificateHashDataType $certificateHashData;

    /**
     * Indicates the type of the requested certificate(s).
     */
    public GetCertificateIdUse $certificateType;

    /**
     * @var list<CertificateHashDataType>|null
     */
    #[ListOf(CertificateHashDataType::class)]
    public ?array $childCertificateHashData = null;

    /**
     * This class does not get 'AdditionalProperties = false' in the schema generation, so it can be extended with arbitrary JSON properties to allow adding custom data.
     */
    public ?object $customData = null;

    /**
     * @param  list<CertificateHashDataType>|null  $childCertificateHashData
     */
    public function __construct(
        CertificateHashDataType $certificateHashData,
        GetCertificateIdUse $certificateType,
        ?array $childCertificateHashData = null,
        ?object $customData = null,
    ) {
        $this->certificateHashData = $certificateHashData;
        $this->certificateType = $certificateType;
        $this->childCertificateHashData = $childCertificateHashData;
        $this->customData = $customData;
    }
}
