<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V21\Calls;

use VampireEnergy\Ocpp\Messages\Call;
use VampireEnergy\Ocpp\V21\Enums\InstallCertificateUse;

class InstallCertificate extends Call
{
    /**
     * Indicates the certificate type that is sent.
     */
    public InstallCertificateUse $certificateType;

    /**
     * A PEM encoded X.509 certificate.
     */
    public string $certificate;

    /**
     * This class does not get 'AdditionalProperties = false' in the schema generation, so it can be extended with arbitrary JSON properties to allow adding custom data.
     */
    public ?object $customData = null;

    public function __construct(
        InstallCertificateUse $certificateType,
        string $certificate,
        ?object $customData = null,
        ?string $uniqueId = null,
    ) {
        parent::__construct($uniqueId);

        $this->certificateType = $certificateType;
        $this->certificate = $certificate;
        $this->customData = $customData;
    }
}
