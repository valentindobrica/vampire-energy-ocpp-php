<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V21\Datatypes;

use VampireEnergy\Ocpp\Attributes\ListOf;
use VampireEnergy\Ocpp\Datatype;

class TariffType extends Datatype
{
    /**
     * Unique id of tariff
     */
    public string $tariffId;

    /**
     * @var list<MessageContentType>|null
     */
    #[ListOf(MessageContentType::class)]
    public ?array $description = null;

    /**
     * Currency code according to ISO 4217
     */
    public string $currency;

    /**
     * Price elements and tax for energy
     */
    public ?TariffEnergyType $energy = null;

    /**
     * Time when this tariff becomes active. When absent, it is immediately active.
     */
    public ?string $validFrom = null;

    /**
     * Price elements and tax for time
     */
    public ?TariffTimeType $chargingTime = null;

    /**
     * Price elements and tax for time
     */
    public ?TariffTimeType $idleTime = null;

    public ?TariffFixedType $fixedFee = null;

    /**
     * Price elements and tax for time
     */
    public ?TariffTimeType $reservationTime = null;

    public ?TariffFixedType $reservationFixed = null;

    /**
     * Price with and without tax. At least one of _exclTax_, _inclTax_ must be present.
     */
    public ?PriceType $minCost = null;

    /**
     * Price with and without tax. At least one of _exclTax_, _inclTax_ must be present.
     */
    public ?PriceType $maxCost = null;

    /**
     * This class does not get 'AdditionalProperties = false' in the schema generation, so it can be extended with arbitrary JSON properties to allow adding custom data.
     */
    public ?object $customData = null;

    /**
     * @param  list<MessageContentType>|null  $description
     */
    public function __construct(
        string $tariffId,
        string $currency,
        ?array $description = null,
        ?TariffEnergyType $energy = null,
        ?string $validFrom = null,
        ?TariffTimeType $chargingTime = null,
        ?TariffTimeType $idleTime = null,
        ?TariffFixedType $fixedFee = null,
        ?TariffTimeType $reservationTime = null,
        ?TariffFixedType $reservationFixed = null,
        ?PriceType $minCost = null,
        ?PriceType $maxCost = null,
        ?object $customData = null,
    ) {
        $this->tariffId = $tariffId;
        $this->description = $description;
        $this->currency = $currency;
        $this->energy = $energy;
        $this->validFrom = $validFrom;
        $this->chargingTime = $chargingTime;
        $this->idleTime = $idleTime;
        $this->fixedFee = $fixedFee;
        $this->reservationTime = $reservationTime;
        $this->reservationFixed = $reservationFixed;
        $this->minCost = $minCost;
        $this->maxCost = $maxCost;
        $this->customData = $customData;
    }
}
