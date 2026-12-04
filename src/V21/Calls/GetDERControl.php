<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V21\Calls;

use VampireEnergy\Ocpp\Messages\Call;
use VampireEnergy\Ocpp\V21\Enums\DERControl;

class GetDERControl extends Call
{
    /**
     * RequestId to be used in ReportDERControlRequest.
     */
    public int $requestId;

    /**
     * True: get a default DER control. False: get a scheduled control.
     */
    public ?bool $isDefault = null;

    /**
     * Type of control settings to retrieve. Not used when _controlId_ is provided.
     */
    public ?DERControl $controlType = null;

    /**
     * Id of setting to get. When omitted all settings for _controlType_ are retrieved.
     */
    public ?string $controlId = null;

    /**
     * This class does not get 'AdditionalProperties = false' in the schema generation, so it can be extended with arbitrary JSON properties to allow adding custom data.
     */
    public ?object $customData = null;

    public function __construct(
        int $requestId,
        ?bool $isDefault = null,
        ?DERControl $controlType = null,
        ?string $controlId = null,
        ?object $customData = null,
        ?string $uniqueId = null,
    ) {
        parent::__construct($uniqueId);

        $this->requestId = $requestId;
        $this->isDefault = $isDefault;
        $this->controlType = $controlType;
        $this->controlId = $controlId;
        $this->customData = $customData;
    }
}
