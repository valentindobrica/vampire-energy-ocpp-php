<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V21\Datatypes;

use VampireEnergy\Ocpp\Attributes\ListOf;
use VampireEnergy\Ocpp\Datatype;

class EVAbsolutePriceScheduleEntryType extends Datatype
{
    /**
     * The amount of seconds of this entry.
     */
    public int $duration;

    /**
     * @var list<EVPriceRuleType>
     */
    #[ListOf(EVPriceRuleType::class)]
    public array $evPriceRule;

    /**
     * This class does not get 'AdditionalProperties = false' in the schema generation, so it can be extended with arbitrary JSON properties to allow adding custom data.
     */
    public ?object $customData = null;

    /**
     * @param  list<EVPriceRuleType>  $evPriceRule
     */
    public function __construct(int $duration, array $evPriceRule, ?object $customData = null)
    {
        $this->duration = $duration;
        $this->evPriceRule = $evPriceRule;
        $this->customData = $customData;
    }
}
