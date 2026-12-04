<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V201\Datatypes;

use VampireEnergy\Ocpp\Datatype;
use VampireEnergy\Ocpp\V201\Enums\HashAlgorithm;

class OCSPRequestDataType extends Datatype
{
    /**
     * This class does not get 'AdditionalProperties = false' in the schema generation, so it can be extended with arbitrary JSON properties to allow adding custom data.
     */
    public ?object $customData = null;

    /**
     * Used algorithms for the hashes provided.
     */
    public HashAlgorithm $hashAlgorithm;

    /**
     * Hashed value of the Issuer DN (Distinguished Name).
     */
    public string $issuerNameHash;

    /**
     * Hashed value of the issuers public key
     */
    public string $issuerKeyHash;

    /**
     * The serial number of the certificate.
     */
    public string $serialNumber;

    /**
     * This contains the responder URL (Case insensitive).
     */
    public string $responderURL;

    public function __construct(
        HashAlgorithm $hashAlgorithm,
        string $issuerNameHash,
        string $issuerKeyHash,
        string $serialNumber,
        string $responderURL,
        ?object $customData = null,
    ) {
        $this->customData = $customData;
        $this->hashAlgorithm = $hashAlgorithm;
        $this->issuerNameHash = $issuerNameHash;
        $this->issuerKeyHash = $issuerKeyHash;
        $this->serialNumber = $serialNumber;
        $this->responderURL = $responderURL;
    }
}
