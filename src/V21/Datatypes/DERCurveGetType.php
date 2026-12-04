<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V21\Datatypes;

use VampireEnergy\Ocpp\Datatype;
use VampireEnergy\Ocpp\V21\Enums\DERControl;

class DERCurveGetType extends Datatype
{
    public DERCurveType $curve;

    /**
     * Id of DER curve
     */
    public string $id;

    /**
     * Type of DER curve
     */
    public DERControl $curveType;

    /**
     * True if this is a default curve
     */
    public bool $isDefault;

    /**
     * True if this setting is superseded by a higher priority setting (i.e. lower value of _priority_)
     */
    public bool $isSuperseded;

    /**
     * This class does not get 'AdditionalProperties = false' in the schema generation, so it can be extended with arbitrary JSON properties to allow adding custom data.
     */
    public ?object $customData = null;

    public function __construct(
        DERCurveType $curve,
        string $id,
        DERControl $curveType,
        bool $isDefault,
        bool $isSuperseded,
        ?object $customData = null,
    ) {
        $this->curve = $curve;
        $this->id = $id;
        $this->curveType = $curveType;
        $this->isDefault = $isDefault;
        $this->isSuperseded = $isSuperseded;
        $this->customData = $customData;
    }
}
