<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V201\Datatypes;

use VampireEnergy\Ocpp\Attributes\ListOf;
use VampireEnergy\Ocpp\Datatype;
use VampireEnergy\Ocpp\V201\Enums\GetCertificateIdUse;

class CertificateHashDataChainType extends Datatype
{
    /**
     * This class does not get 'AdditionalProperties = false' in the schema generation, so it can be extended with arbitrary JSON properties to allow adding custom data.
     */
    public ?object $customData = null;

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
     * @param  list<CertificateHashDataType>|null  $childCertificateHashData
     */
    public function __construct(
        CertificateHashDataType $certificateHashData,
        GetCertificateIdUse $certificateType,
        ?object $customData = null,
        ?array $childCertificateHashData = null,
    ) {
        $this->customData = $customData;
        $this->certificateHashData = $certificateHashData;
        $this->certificateType = $certificateType;
        $this->childCertificateHashData = $childCertificateHashData;
    }
}
