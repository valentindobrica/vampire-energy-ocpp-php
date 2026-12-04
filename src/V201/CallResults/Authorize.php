<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V201\CallResults;

use VampireEnergy\Ocpp\Messages\CallResult;
use VampireEnergy\Ocpp\V201\Datatypes\IdTokenInfoType;
use VampireEnergy\Ocpp\V201\Enums\AuthorizeCertificateStatus;

class Authorize extends CallResult
{
    /**
     * This class does not get 'AdditionalProperties = false' in the schema generation, so it can be extended with arbitrary JSON properties to allow adding custom data.
     */
    public ?object $customData = null;

    /**
     * ID_ Token
     * urn:x-oca:ocpp:uid:2:233247
     * Contains status information about an identifier.
     * It is advised to not stop charging for a token that expires during charging, as ExpiryDate is only used for caching purposes. If ExpiryDate is not given, the status has no end date.
     */
    public IdTokenInfoType $idTokenInfo;

    /**
     * Certificate status information.
     * - if all certificates are valid: return 'Accepted'.
     * - if one of the certificates was revoked, return 'CertificateRevoked'.
     */
    public ?AuthorizeCertificateStatus $certificateStatus = null;

    public function __construct(
        string $uniqueId,
        IdTokenInfoType $idTokenInfo,
        ?object $customData = null,
        ?AuthorizeCertificateStatus $certificateStatus = null,
    ) {
        parent::__construct($uniqueId);

        $this->customData = $customData;
        $this->idTokenInfo = $idTokenInfo;
        $this->certificateStatus = $certificateStatus;
    }
}
