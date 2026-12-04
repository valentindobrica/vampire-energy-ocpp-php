<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V21\Calls;

use VampireEnergy\Ocpp\Messages\Call;

class VatNumberValidation extends Call
{
    /**
     * VAT number to check.
     */
    public string $vatNumber;

    /**
     * EVSE id for which check is done
     */
    public ?int $evseId = null;

    /**
     * This class does not get 'AdditionalProperties = false' in the schema generation, so it can be extended with arbitrary JSON properties to allow adding custom data.
     */
    public ?object $customData = null;

    public function __construct(
        string $vatNumber,
        ?int $evseId = null,
        ?object $customData = null,
        ?string $uniqueId = null,
    ) {
        parent::__construct($uniqueId);

        $this->vatNumber = $vatNumber;
        $this->evseId = $evseId;
        $this->customData = $customData;
    }
}
