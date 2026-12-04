<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V21\Datatypes;

use VampireEnergy\Ocpp\Attributes\ListOf;
use VampireEnergy\Ocpp\Datatype;

class ConsumptionCostType extends Datatype
{
    /**
     * The lowest level of consumption that defines the starting point of this consumption block. The block interval extends to the start of the next interval.
     */
    public float $startValue;

    /**
     * @var list<CostType>
     */
    #[ListOf(CostType::class)]
    public array $cost;

    /**
     * This class does not get 'AdditionalProperties = false' in the schema generation, so it can be extended with arbitrary JSON properties to allow adding custom data.
     */
    public ?object $customData = null;

    /**
     * @param  list<CostType>  $cost
     */
    public function __construct(float $startValue, array $cost, ?object $customData = null)
    {
        $this->startValue = $startValue;
        $this->cost = $cost;
        $this->customData = $customData;
    }
}
