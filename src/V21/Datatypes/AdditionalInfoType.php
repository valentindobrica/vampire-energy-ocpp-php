<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V21\Datatypes;

use VampireEnergy\Ocpp\Datatype;

class AdditionalInfoType extends Datatype
{
    /**
     * *(2.1)* This field specifies the additional IdToken.
     */
    public string $additionalIdToken;

    /**
     * _additionalInfo_ can be used to send extra information to CSMS in addition to the regular authorization with _IdToken_. _AdditionalInfo_ contains one or more custom _types_, which need to be agreed upon by all parties involved. When the _type_ is not supported, the CSMS/Charging Station MAY ignore the _additionalInfo_.
     */
    public string $type;

    /**
     * This class does not get 'AdditionalProperties = false' in the schema generation, so it can be extended with arbitrary JSON properties to allow adding custom data.
     */
    public ?object $customData = null;

    public function __construct(string $additionalIdToken, string $type, ?object $customData = null)
    {
        $this->additionalIdToken = $additionalIdToken;
        $this->type = $type;
        $this->customData = $customData;
    }
}
