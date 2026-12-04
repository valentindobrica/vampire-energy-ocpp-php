<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V21\CallResults;

use VampireEnergy\Ocpp\Attributes\ListOf;
use VampireEnergy\Ocpp\Messages\CallResult;
use VampireEnergy\Ocpp\V21\Datatypes\CertificateStatusType;

class GetCertificateChainStatus extends CallResult
{
    /**
     * @var list<CertificateStatusType>
     */
    #[ListOf(CertificateStatusType::class)]
    public array $certificateStatus;

    /**
     * This class does not get 'AdditionalProperties = false' in the schema generation, so it can be extended with arbitrary JSON properties to allow adding custom data.
     */
    public ?object $customData = null;

    /**
     * @param  list<CertificateStatusType>  $certificateStatus
     */
    public function __construct(string $uniqueId, array $certificateStatus, ?object $customData = null)
    {
        parent::__construct($uniqueId);

        $this->certificateStatus = $certificateStatus;
        $this->customData = $customData;
    }
}
