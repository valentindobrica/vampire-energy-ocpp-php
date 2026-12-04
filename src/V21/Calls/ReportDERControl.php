<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V21\Calls;

use VampireEnergy\Ocpp\Attributes\ListOf;
use VampireEnergy\Ocpp\Messages\Call;
use VampireEnergy\Ocpp\V21\Datatypes\DERCurveGetType;
use VampireEnergy\Ocpp\V21\Datatypes\EnterServiceGetType;
use VampireEnergy\Ocpp\V21\Datatypes\FixedPFGetType;
use VampireEnergy\Ocpp\V21\Datatypes\FixedVarGetType;
use VampireEnergy\Ocpp\V21\Datatypes\FreqDroopGetType;
use VampireEnergy\Ocpp\V21\Datatypes\GradientGetType;
use VampireEnergy\Ocpp\V21\Datatypes\LimitMaxDischargeGetType;

class ReportDERControl extends Call
{
    /**
     * @var list<DERCurveGetType>|null
     */
    #[ListOf(DERCurveGetType::class)]
    public ?array $curve = null;

    /**
     * @var list<EnterServiceGetType>|null
     */
    #[ListOf(EnterServiceGetType::class)]
    public ?array $enterService = null;

    /**
     * @var list<FixedPFGetType>|null
     */
    #[ListOf(FixedPFGetType::class)]
    public ?array $fixedPFAbsorb = null;

    /**
     * @var list<FixedPFGetType>|null
     */
    #[ListOf(FixedPFGetType::class)]
    public ?array $fixedPFInject = null;

    /**
     * @var list<FixedVarGetType>|null
     */
    #[ListOf(FixedVarGetType::class)]
    public ?array $fixedVar = null;

    /**
     * @var list<FreqDroopGetType>|null
     */
    #[ListOf(FreqDroopGetType::class)]
    public ?array $freqDroop = null;

    /**
     * @var list<GradientGetType>|null
     */
    #[ListOf(GradientGetType::class)]
    public ?array $gradient = null;

    /**
     * @var list<LimitMaxDischargeGetType>|null
     */
    #[ListOf(LimitMaxDischargeGetType::class)]
    public ?array $limitMaxDischarge = null;

    /**
     * RequestId from GetDERControlRequest.
     */
    public int $requestId;

    /**
     * To Be Continued. Default value when omitted: false. +
     * False indicates that there are no further messages as part of this report.
     */
    public ?bool $tbc = null;

    /**
     * This class does not get 'AdditionalProperties = false' in the schema generation, so it can be extended with arbitrary JSON properties to allow adding custom data.
     */
    public ?object $customData = null;

    /**
     * @param  list<DERCurveGetType>|null  $curve
     * @param  list<EnterServiceGetType>|null  $enterService
     * @param  list<FixedPFGetType>|null  $fixedPFAbsorb
     * @param  list<FixedPFGetType>|null  $fixedPFInject
     * @param  list<FixedVarGetType>|null  $fixedVar
     * @param  list<FreqDroopGetType>|null  $freqDroop
     * @param  list<GradientGetType>|null  $gradient
     * @param  list<LimitMaxDischargeGetType>|null  $limitMaxDischarge
     */
    public function __construct(
        int $requestId,
        ?array $curve = null,
        ?array $enterService = null,
        ?array $fixedPFAbsorb = null,
        ?array $fixedPFInject = null,
        ?array $fixedVar = null,
        ?array $freqDroop = null,
        ?array $gradient = null,
        ?array $limitMaxDischarge = null,
        ?bool $tbc = null,
        ?object $customData = null,
        ?string $uniqueId = null,
    ) {
        parent::__construct($uniqueId);

        $this->curve = $curve;
        $this->enterService = $enterService;
        $this->fixedPFAbsorb = $fixedPFAbsorb;
        $this->fixedPFInject = $fixedPFInject;
        $this->fixedVar = $fixedVar;
        $this->freqDroop = $freqDroop;
        $this->gradient = $gradient;
        $this->limitMaxDischarge = $limitMaxDischarge;
        $this->requestId = $requestId;
        $this->tbc = $tbc;
        $this->customData = $customData;
    }
}
