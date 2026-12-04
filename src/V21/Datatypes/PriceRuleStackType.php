<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V21\Datatypes;

use VampireEnergy\Ocpp\Attributes\ListOf;
use VampireEnergy\Ocpp\Datatype;

class PriceRuleStackType extends Datatype
{
    /**
     * Duration of the stack of price rules.  he amount of seconds that define the duration of the given PriceRule(s).
     */
    public int $duration;

    /**
     * @var list<PriceRuleType>
     */
    #[ListOf(PriceRuleType::class)]
    public array $priceRule;

    /**
     * This class does not get 'AdditionalProperties = false' in the schema generation, so it can be extended with arbitrary JSON properties to allow adding custom data.
     */
    public ?object $customData = null;

    /**
     * @param  list<PriceRuleType>  $priceRule
     */
    public function __construct(int $duration, array $priceRule, ?object $customData = null)
    {
        $this->duration = $duration;
        $this->priceRule = $priceRule;
        $this->customData = $customData;
    }
}
