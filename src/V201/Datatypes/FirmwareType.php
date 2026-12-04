<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V201\Datatypes;

use VampireEnergy\Ocpp\Datatype;

class FirmwareType extends Datatype
{
    /**
     * This class does not get 'AdditionalProperties = false' in the schema generation, so it can be extended with arbitrary JSON properties to allow adding custom data.
     */
    public ?object $customData = null;

    /**
     * Firmware. Location. URI
     * urn:x-enexis:ecdm:uid:1:569460
     * URI defining the origin of the firmware.
     */
    public string $location;

    /**
     * Firmware. Retrieve. Date_ Time
     * urn:x-enexis:ecdm:uid:1:569461
     * Date and time at which the firmware shall be retrieved.
     */
    public string $retrieveDateTime;

    /**
     * Firmware. Install. Date_ Time
     * urn:x-enexis:ecdm:uid:1:569462
     * Date and time at which the firmware shall be installed.
     */
    public ?string $installDateTime = null;

    /**
     * Certificate with which the firmware was signed.
     * PEM encoded X.509 certificate.
     */
    public ?string $signingCertificate = null;

    /**
     * Firmware. Signature. Signature
     * urn:x-enexis:ecdm:uid:1:569464
     * Base64 encoded firmware signature.
     */
    public ?string $signature = null;

    public function __construct(
        string $location,
        string $retrieveDateTime,
        ?object $customData = null,
        ?string $installDateTime = null,
        ?string $signingCertificate = null,
        ?string $signature = null,
    ) {
        $this->customData = $customData;
        $this->location = $location;
        $this->retrieveDateTime = $retrieveDateTime;
        $this->installDateTime = $installDateTime;
        $this->signingCertificate = $signingCertificate;
        $this->signature = $signature;
    }
}
