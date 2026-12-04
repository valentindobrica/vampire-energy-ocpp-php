<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V21\Calls;

use VampireEnergy\Ocpp\Messages\Call;
use VampireEnergy\Ocpp\V21\Datatypes\DERCurveType;
use VampireEnergy\Ocpp\V21\Datatypes\EnterServiceType;
use VampireEnergy\Ocpp\V21\Datatypes\FixedPFType;
use VampireEnergy\Ocpp\V21\Datatypes\FixedVarType;
use VampireEnergy\Ocpp\V21\Datatypes\FreqDroopType;
use VampireEnergy\Ocpp\V21\Datatypes\GradientType;
use VampireEnergy\Ocpp\V21\Datatypes\LimitMaxDischargeType;
use VampireEnergy\Ocpp\V21\Enums\DERControl;

class SetDERControl extends Call
{
    /**
     * True if this is a default DER control
     */
    public bool $isDefault;

    /**
     * Unique id of this control, e.g. UUID
     */
    public string $controlId;

    /**
     * Type of control.  Determines which setting field below is used.
     */
    public DERControl $controlType;

    public ?DERCurveType $curve = null;

    public ?EnterServiceType $enterService = null;

    public ?FixedPFType $fixedPFAbsorb = null;

    public ?FixedPFType $fixedPFInject = null;

    public ?FixedVarType $fixedVar = null;

    public ?FreqDroopType $freqDroop = null;

    public ?GradientType $gradient = null;

    public ?LimitMaxDischargeType $limitMaxDischarge = null;

    /**
     * This class does not get 'AdditionalProperties = false' in the schema generation, so it can be extended with arbitrary JSON properties to allow adding custom data.
     */
    public ?object $customData = null;

    public function __construct(
        bool $isDefault,
        string $controlId,
        DERControl $controlType,
        ?DERCurveType $curve = null,
        ?EnterServiceType $enterService = null,
        ?FixedPFType $fixedPFAbsorb = null,
        ?FixedPFType $fixedPFInject = null,
        ?FixedVarType $fixedVar = null,
        ?FreqDroopType $freqDroop = null,
        ?GradientType $gradient = null,
        ?LimitMaxDischargeType $limitMaxDischarge = null,
        ?object $customData = null,
        ?string $uniqueId = null,
    ) {
        parent::__construct($uniqueId);

        $this->isDefault = $isDefault;
        $this->controlId = $controlId;
        $this->controlType = $controlType;
        $this->curve = $curve;
        $this->enterService = $enterService;
        $this->fixedPFAbsorb = $fixedPFAbsorb;
        $this->fixedPFInject = $fixedPFInject;
        $this->fixedVar = $fixedVar;
        $this->freqDroop = $freqDroop;
        $this->gradient = $gradient;
        $this->limitMaxDischarge = $limitMaxDischarge;
        $this->customData = $customData;
    }
}
