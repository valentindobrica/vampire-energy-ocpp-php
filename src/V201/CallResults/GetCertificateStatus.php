<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V201\CallResults;

use VampireEnergy\Ocpp\Messages\CallResult;
use VampireEnergy\Ocpp\V201\Datatypes\StatusInfoType;
use VampireEnergy\Ocpp\V201\Enums\GetCertificateStatus as GetCertificateStatusEnum;

class GetCertificateStatus extends CallResult
{
    /**
     * This class does not get 'AdditionalProperties = false' in the schema generation, so it can be extended with arbitrary JSON properties to allow adding custom data.
     */
    public ?object $customData = null;

    /**
     * This indicates whether the charging station was able to retrieve the OCSP certificate status.
     */
    public GetCertificateStatusEnum $status;

    /**
     * Element providing more information about the status.
     */
    public ?StatusInfoType $statusInfo = null;

    /**
     * OCSPResponse class as defined in <<ref-ocpp_security_24, IETF RFC 6960>>. DER encoded (as defined in <<ref-ocpp_security_24, IETF RFC 6960>>), and then base64 encoded. MAY only be omitted when status is not Accepted.
     */
    public ?string $ocspResult = null;

    public function __construct(
        string $uniqueId,
        GetCertificateStatusEnum $status,
        ?object $customData = null,
        ?StatusInfoType $statusInfo = null,
        ?string $ocspResult = null,
    ) {
        parent::__construct($uniqueId);

        $this->customData = $customData;
        $this->status = $status;
        $this->statusInfo = $statusInfo;
        $this->ocspResult = $ocspResult;
    }
}
