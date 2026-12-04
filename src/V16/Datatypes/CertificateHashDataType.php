<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V16\Datatypes;

use VampireEnergy\Ocpp\Datatype;
use VampireEnergy\Ocpp\V16\Enums\HashAlgorithm;

class CertificateHashDataType extends Datatype
{
    public HashAlgorithm $hashAlgorithm;

    public string $issuerNameHash;

    public string $issuerKeyHash;

    public string $serialNumber;

    public function __construct(
        HashAlgorithm $hashAlgorithm,
        string $issuerNameHash,
        string $issuerKeyHash,
        string $serialNumber,
    ) {
        $this->hashAlgorithm = $hashAlgorithm;
        $this->issuerNameHash = $issuerNameHash;
        $this->issuerKeyHash = $issuerKeyHash;
        $this->serialNumber = $serialNumber;
    }
}
