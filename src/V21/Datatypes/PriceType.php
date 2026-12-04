<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V21\Datatypes;

use VampireEnergy\Ocpp\Attributes\ListOf;
use VampireEnergy\Ocpp\Datatype;

class PriceType extends Datatype
{
    /**
     * Price/cost excluding tax. Can be absent if _inclTax_ is present.
     */
    public ?float $exclTax = null;

    /**
     * Price/cost including tax. Can be absent if _exclTax_ is present.
     */
    public ?float $inclTax = null;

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
     * @param  list<TaxRateType>|null  $taxRates
     */
    public function __construct(
        ?float $exclTax = null,
        ?float $inclTax = null,
        ?array $taxRates = null,
        ?object $customData = null,
    ) {
        $this->exclTax = $exclTax;
        $this->inclTax = $inclTax;
        $this->taxRates = $taxRates;
        $this->customData = $customData;
    }
}
