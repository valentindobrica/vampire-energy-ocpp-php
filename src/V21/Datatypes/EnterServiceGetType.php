<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V21\Datatypes;

use VampireEnergy\Ocpp\Datatype;

class EnterServiceGetType extends Datatype
{
    public EnterServiceType $enterService;

    /**
     * Id of setting
     */
    public string $id;

    /**
     * This class does not get 'AdditionalProperties = false' in the schema generation, so it can be extended with arbitrary JSON properties to allow adding custom data.
     */
    public ?object $customData = null;

    public function __construct(EnterServiceType $enterService, string $id, ?object $customData = null)
    {
        $this->enterService = $enterService;
        $this->id = $id;
        $this->customData = $customData;
    }
}
