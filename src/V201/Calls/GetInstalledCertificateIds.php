<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V201\Calls;

use VampireEnergy\Ocpp\Attributes\ListOf;
use VampireEnergy\Ocpp\Messages\Call;
use VampireEnergy\Ocpp\V201\Enums\GetCertificateIdUse;

class GetInstalledCertificateIds extends Call
{
    /**
     * This class does not get 'AdditionalProperties = false' in the schema generation, so it can be extended with arbitrary JSON properties to allow adding custom data.
     */
    public ?object $customData = null;

    /**
     * Indicates the type of certificates requested. When omitted, all certificate types are requested.
     *
     * @var list<GetCertificateIdUse>|null
     */
    #[ListOf(GetCertificateIdUse::class)]
    public ?array $certificateType = null;

    /**
     * @param  list<GetCertificateIdUse>|null  $certificateType
     */
    public function __construct(?object $customData = null, ?array $certificateType = null, ?string $uniqueId = null)
    {
        parent::__construct($uniqueId);

        $this->customData = $customData;
        $this->certificateType = $certificateType;
    }
}
