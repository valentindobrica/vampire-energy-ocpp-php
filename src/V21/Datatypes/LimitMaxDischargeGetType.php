<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V21\Datatypes;

use VampireEnergy\Ocpp\Datatype;

class LimitMaxDischargeGetType extends Datatype
{
    /**
     * Id of setting
     */
    public string $id;

    /**
     * True if setting is a default control.
     */
    public bool $isDefault;

    /**
     * True if this setting is superseded by a higher priority setting (i.e. lower value of _priority_)
     */
    public bool $isSuperseded;

    public LimitMaxDischargeType $limitMaxDischarge;

    /**
     * This class does not get 'AdditionalProperties = false' in the schema generation, so it can be extended with arbitrary JSON properties to allow adding custom data.
     */
    public ?object $customData = null;

    public function __construct(
        string $id,
        bool $isDefault,
        bool $isSuperseded,
        LimitMaxDischargeType $limitMaxDischarge,
        ?object $customData = null,
    ) {
        $this->id = $id;
        $this->isDefault = $isDefault;
        $this->isSuperseded = $isSuperseded;
        $this->limitMaxDischarge = $limitMaxDischarge;
        $this->customData = $customData;
    }
}
