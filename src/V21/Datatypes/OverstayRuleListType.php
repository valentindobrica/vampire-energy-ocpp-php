<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V21\Datatypes;

use VampireEnergy\Ocpp\Attributes\ListOf;
use VampireEnergy\Ocpp\Datatype;

class OverstayRuleListType extends Datatype
{
    /**
     * Part of ISO 15118-20 price schedule.
     */
    public ?RationalNumberType $overstayPowerThreshold = null;

    /**
     * @var list<OverstayRuleType>
     */
    #[ListOf(OverstayRuleType::class)]
    public array $overstayRule;

    /**
     * Time till overstay is applied in seconds.
     */
    public ?int $overstayTimeThreshold = null;

    /**
     * This class does not get 'AdditionalProperties = false' in the schema generation, so it can be extended with arbitrary JSON properties to allow adding custom data.
     */
    public ?object $customData = null;

    /**
     * @param  list<OverstayRuleType>  $overstayRule
     */
    public function __construct(
        array $overstayRule,
        ?RationalNumberType $overstayPowerThreshold = null,
        ?int $overstayTimeThreshold = null,
        ?object $customData = null,
    ) {
        $this->overstayPowerThreshold = $overstayPowerThreshold;
        $this->overstayRule = $overstayRule;
        $this->overstayTimeThreshold = $overstayTimeThreshold;
        $this->customData = $customData;
    }
}
