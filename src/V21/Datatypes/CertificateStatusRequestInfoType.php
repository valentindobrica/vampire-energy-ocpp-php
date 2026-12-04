<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V21\Datatypes;

use VampireEnergy\Ocpp\Datatype;
use VampireEnergy\Ocpp\V21\Enums\CertificateStatusSource;

class CertificateStatusRequestInfoType extends Datatype
{
    public CertificateHashDataType $certificateHashData;

    /**
     * Source of status: OCSP, CRL
     */
    public CertificateStatusSource $source;

    /**
     * URL(s) of _source_.
     *
     * @var list<string>
     */
    public array $urls;

    /**
     * This class does not get 'AdditionalProperties = false' in the schema generation, so it can be extended with arbitrary JSON properties to allow adding custom data.
     */
    public ?object $customData = null;

    /**
     * @param  list<string>  $urls
     */
    public function __construct(
        CertificateHashDataType $certificateHashData,
        CertificateStatusSource $source,
        array $urls,
        ?object $customData = null,
    ) {
        $this->certificateHashData = $certificateHashData;
        $this->source = $source;
        $this->urls = $urls;
        $this->customData = $customData;
    }
}
