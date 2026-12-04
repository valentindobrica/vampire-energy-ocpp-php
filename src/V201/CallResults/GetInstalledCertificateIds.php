<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V201\CallResults;

use VampireEnergy\Ocpp\Attributes\ListOf;
use VampireEnergy\Ocpp\Messages\CallResult;
use VampireEnergy\Ocpp\V201\Datatypes\CertificateHashDataChainType;
use VampireEnergy\Ocpp\V201\Datatypes\StatusInfoType;
use VampireEnergy\Ocpp\V201\Enums\GetInstalledCertificateStatus;

class GetInstalledCertificateIds extends CallResult
{
    /**
     * This class does not get 'AdditionalProperties = false' in the schema generation, so it can be extended with arbitrary JSON properties to allow adding custom data.
     */
    public ?object $customData = null;

    /**
     * Charging Station indicates if it can process the request.
     */
    public GetInstalledCertificateStatus $status;

    /**
     * Element providing more information about the status.
     */
    public ?StatusInfoType $statusInfo = null;

    /**
     * @var list<CertificateHashDataChainType>|null
     */
    #[ListOf(CertificateHashDataChainType::class)]
    public ?array $certificateHashDataChain = null;

    /**
     * @param  list<CertificateHashDataChainType>|null  $certificateHashDataChain
     */
    public function __construct(
        string $uniqueId,
        GetInstalledCertificateStatus $status,
        ?object $customData = null,
        ?StatusInfoType $statusInfo = null,
        ?array $certificateHashDataChain = null,
    ) {
        parent::__construct($uniqueId);

        $this->customData = $customData;
        $this->status = $status;
        $this->statusInfo = $statusInfo;
        $this->certificateHashDataChain = $certificateHashDataChain;
    }
}
