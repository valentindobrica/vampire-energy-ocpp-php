<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V201\CallResults;

use VampireEnergy\Ocpp\Messages\CallResult;
use VampireEnergy\Ocpp\V201\Datatypes\StatusInfoType;
use VampireEnergy\Ocpp\V201\Enums\Iso15118EVCertificateStatus;

class Get15118EVCertificate extends CallResult
{
    /**
     * This class does not get 'AdditionalProperties = false' in the schema generation, so it can be extended with arbitrary JSON properties to allow adding custom data.
     */
    public ?object $customData = null;

    /**
     * Indicates whether the message was processed properly.
     */
    public Iso15118EVCertificateStatus $status;

    /**
     * Element providing more information about the status.
     */
    public ?StatusInfoType $statusInfo = null;

    /**
     * Raw CertificateInstallationRes response for the EV, Base64 encoded.
     */
    public string $exiResponse;

    public function __construct(
        string $uniqueId,
        Iso15118EVCertificateStatus $status,
        string $exiResponse,
        ?object $customData = null,
        ?StatusInfoType $statusInfo = null,
    ) {
        parent::__construct($uniqueId);

        $this->customData = $customData;
        $this->status = $status;
        $this->statusInfo = $statusInfo;
        $this->exiResponse = $exiResponse;
    }
}
