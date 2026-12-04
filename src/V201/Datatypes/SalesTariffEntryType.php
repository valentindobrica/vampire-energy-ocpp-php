<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V201\Datatypes;

use VampireEnergy\Ocpp\Attributes\ListOf;
use VampireEnergy\Ocpp\Datatype;

class SalesTariffEntryType extends Datatype
{
    /**
     * This class does not get 'AdditionalProperties = false' in the schema generation, so it can be extended with arbitrary JSON properties to allow adding custom data.
     */
    public ?object $customData = null;

    /**
     * Relative_ Timer_ Interval
     * urn:x-oca:ocpp:uid:2:233270
     */
    public RelativeTimeIntervalType $relativeTimeInterval;

    /**
     * Sales_ Tariff_ Entry. E_ Price_ Level. Unsigned_ Integer
     * urn:x-oca:ocpp:uid:1:569281
     * Defines the price level of this SalesTariffEntry (referring to NumEPriceLevels). Small values for the EPriceLevel represent a cheaper TariffEntry. Large values for the EPriceLevel represent a more expensive TariffEntry.
     */
    public ?int $ePriceLevel = null;

    /**
     * @var list<ConsumptionCostType>|null
     */
    #[ListOf(ConsumptionCostType::class)]
    public ?array $consumptionCost = null;

    /**
     * @param  list<ConsumptionCostType>|null  $consumptionCost
     */
    public function __construct(
        RelativeTimeIntervalType $relativeTimeInterval,
        ?object $customData = null,
        ?int $ePriceLevel = null,
        ?array $consumptionCost = null,
    ) {
        $this->customData = $customData;
        $this->relativeTimeInterval = $relativeTimeInterval;
        $this->ePriceLevel = $ePriceLevel;
        $this->consumptionCost = $consumptionCost;
    }
}
