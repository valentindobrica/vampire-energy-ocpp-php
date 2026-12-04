<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V21\Calls;

use VampireEnergy\Ocpp\Attributes\ListOf;
use VampireEnergy\Ocpp\Messages\Call;
use VampireEnergy\Ocpp\V21\Enums\GetCertificateIdUse;

class GetInstalledCertificateIds extends Call
{
    /**
     * Indicates the type of certificates requested. When omitted, all certificate types are requested.
     *
     * @var list<GetCertificateIdUse>|null
     */
    #[ListOf(GetCertificateIdUse::class)]
    public ?array $certificateType = null;

    /**
     * This class does not get 'AdditionalProperties = false' in the schema generation, so it can be extended with arbitrary JSON properties to allow adding custom data.
     */
    public ?object $customData = null;

    /**
     * @param  list<GetCertificateIdUse>|null  $certificateType
     */
    public function __construct(?array $certificateType = null, ?object $customData = null, ?string $uniqueId = null)
    {
        parent::__construct($uniqueId);

        $this->certificateType = $certificateType;
        $this->customData = $customData;
    }
}
