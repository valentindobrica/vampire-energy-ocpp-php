<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V21\Datatypes;

use VampireEnergy\Ocpp\Attributes\ListOf;
use VampireEnergy\Ocpp\Datatype;

class TariffFixedType extends Datatype
{
    /**
     * @var list<TariffFixedPriceType>
     */
    #[ListOf(TariffFixedPriceType::class)]
    public array $prices;

    /**
     * @var list<TaxRateType>|null
     */
    #[ListOf(TaxRateType::class)]
    public ?array $taxRates = null;

    /**
     * This class does not get 'AdditionalProperties = false' in the schema generation, so it can be extended with arbitrary JSON properties to allow adding custom data.
     */
    public ?object $customData = null;

    /**
     * @param  list<TariffFixedPriceType>  $prices
     * @param  list<TaxRateType>|null  $taxRates
     */
    public function __construct(array $prices, ?array $taxRates = null, ?object $customData = null)
    {
        $this->prices = $prices;
        $this->taxRates = $taxRates;
        $this->customData = $customData;
    }
}
