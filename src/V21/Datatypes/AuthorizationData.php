<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V21\Datatypes;

use VampireEnergy\Ocpp\Datatype;

class AuthorizationData extends Datatype
{
    /**
     * Contains a case insensitive identifier to use for the authorization and the type of authorization to support multiple forms of identifiers.
     */
    public IdTokenType $idToken;

    /**
     * Contains status information about an identifier.
     * It is advised to not stop charging for a token that expires during charging, as ExpiryDate is only used for caching purposes. If ExpiryDate is not given, the status has no end date.
     */
    public ?IdTokenInfoType $idTokenInfo = null;

    /**
     * This class does not get 'AdditionalProperties = false' in the schema generation, so it can be extended with arbitrary JSON properties to allow adding custom data.
     */
    public ?object $customData = null;

    public function __construct(
        IdTokenType $idToken,
        ?IdTokenInfoType $idTokenInfo = null,
        ?object $customData = null,
    ) {
        $this->idToken = $idToken;
        $this->idTokenInfo = $idTokenInfo;
        $this->customData = $customData;
    }
}
