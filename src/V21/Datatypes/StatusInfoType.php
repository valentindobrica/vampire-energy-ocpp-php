<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V21\Datatypes;

use VampireEnergy\Ocpp\Datatype;

class StatusInfoType extends Datatype
{
    /**
     * A predefined code for the reason why the status is returned in this response. The string is case-insensitive.
     */
    public string $reasonCode;

    /**
     * Additional text to provide detailed information.
     */
    public ?string $additionalInfo = null;

    /**
     * This class does not get 'AdditionalProperties = false' in the schema generation, so it can be extended with arbitrary JSON properties to allow adding custom data.
     */
    public ?object $customData = null;

    public function __construct(string $reasonCode, ?string $additionalInfo = null, ?object $customData = null)
    {
        $this->reasonCode = $reasonCode;
        $this->additionalInfo = $additionalInfo;
        $this->customData = $customData;
    }
}
