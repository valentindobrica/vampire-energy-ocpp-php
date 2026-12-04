<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V21\Calls;

use VampireEnergy\Ocpp\Attributes\ListOf;
use VampireEnergy\Ocpp\Messages\Call;
use VampireEnergy\Ocpp\V21\Datatypes\CertificateStatusRequestInfoType;

class GetCertificateChainStatus extends Call
{
    /**
     * @var list<CertificateStatusRequestInfoType>
     */
    #[ListOf(CertificateStatusRequestInfoType::class)]
    public array $certificateStatusRequests;

    /**
     * This class does not get 'AdditionalProperties = false' in the schema generation, so it can be extended with arbitrary JSON properties to allow adding custom data.
     */
    public ?object $customData = null;

    /**
     * @param  list<CertificateStatusRequestInfoType>  $certificateStatusRequests
     */
    public function __construct(
        array $certificateStatusRequests,
        ?object $customData = null,
        ?string $uniqueId = null,
    ) {
        parent::__construct($uniqueId);

        $this->certificateStatusRequests = $certificateStatusRequests;
        $this->customData = $customData;
    }
}
