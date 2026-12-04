<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V21\Calls;

use VampireEnergy\Ocpp\Messages\Call;
use VampireEnergy\Ocpp\V21\Enums\DERControl;

class ClearDERControl extends Call
{
    /**
     * True: clearing default DER controls. False: clearing scheduled controls.
     */
    public bool $isDefault;

    /**
     * Name of control settings to clear. Not used when _controlId_ is provided.
     */
    public ?DERControl $controlType = null;

    /**
     * Id of control setting to clear. When omitted all settings for _controlType_ are cleared.
     */
    public ?string $controlId = null;

    /**
     * This class does not get 'AdditionalProperties = false' in the schema generation, so it can be extended with arbitrary JSON properties to allow adding custom data.
     */
    public ?object $customData = null;

    public function __construct(
        bool $isDefault,
        ?DERControl $controlType = null,
        ?string $controlId = null,
        ?object $customData = null,
        ?string $uniqueId = null,
    ) {
        parent::__construct($uniqueId);

        $this->isDefault = $isDefault;
        $this->controlType = $controlType;
        $this->controlId = $controlId;
        $this->customData = $customData;
    }
}
