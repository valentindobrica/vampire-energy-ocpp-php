<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V201\Calls;

use VampireEnergy\Ocpp\Attributes\ListOf;
use VampireEnergy\Ocpp\Messages\Call;
use VampireEnergy\Ocpp\V201\Datatypes\IdTokenType;
use VampireEnergy\Ocpp\V201\Datatypes\OCSPRequestDataType;

class Authorize extends Call
{
    /**
     * This class does not get 'AdditionalProperties = false' in the schema generation, so it can be extended with arbitrary JSON properties to allow adding custom data.
     */
    public ?object $customData = null;

    /**
     * Contains a case insensitive identifier to use for the authorization and the type of authorization to support multiple forms of identifiers.
     */
    public IdTokenType $idToken;

    /**
     * The X.509 certificated presented by EV and encoded in PEM format.
     */
    public ?string $certificate = null;

    /**
     * @var list<OCSPRequestDataType>|null
     */
    #[ListOf(OCSPRequestDataType::class)]
    public ?array $iso15118CertificateHashData = null;

    /**
     * @param  list<OCSPRequestDataType>|null  $iso15118CertificateHashData
     */
    public function __construct(
        IdTokenType $idToken,
        ?object $customData = null,
        ?string $certificate = null,
        ?array $iso15118CertificateHashData = null,
        ?string $uniqueId = null,
    ) {
        parent::__construct($uniqueId);

        $this->customData = $customData;
        $this->idToken = $idToken;
        $this->certificate = $certificate;
        $this->iso15118CertificateHashData = $iso15118CertificateHashData;
    }
}
