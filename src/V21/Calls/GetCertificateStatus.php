<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V21\Calls;

use VampireEnergy\Ocpp\Messages\Call;
use VampireEnergy\Ocpp\V21\Datatypes\OCSPRequestDataType;

class GetCertificateStatus extends Call
{
    /**
     * Information about a certificate for an OCSP check.
     */
    public OCSPRequestDataType $ocspRequestData;

    /**
     * This class does not get 'AdditionalProperties = false' in the schema generation, so it can be extended with arbitrary JSON properties to allow adding custom data.
     */
    public ?object $customData = null;

    public function __construct(
        OCSPRequestDataType $ocspRequestData,
        ?object $customData = null,
        ?string $uniqueId = null,
    ) {
        parent::__construct($uniqueId);

        $this->ocspRequestData = $ocspRequestData;
        $this->customData = $customData;
    }
}
