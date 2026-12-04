<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V201\Datatypes;

use VampireEnergy\Ocpp\Datatype;

class AdditionalInfoType extends Datatype
{
    /**
     * This class does not get 'AdditionalProperties = false' in the schema generation, so it can be extended with arbitrary JSON properties to allow adding custom data.
     */
    public ?object $customData = null;

    /**
     * This field specifies the additional IdToken.
     */
    public string $additionalIdToken;

    /**
     * This defines the type of the additionalIdToken. This is a custom type, so the implementation needs to be agreed upon by all involved parties.
     */
    public string $type;

    public function __construct(string $additionalIdToken, string $type, ?object $customData = null)
    {
        $this->customData = $customData;
        $this->additionalIdToken = $additionalIdToken;
        $this->type = $type;
    }
}
