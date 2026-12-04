<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V21\Datatypes;

use VampireEnergy\Ocpp\Attributes\ListOf;
use VampireEnergy\Ocpp\Datatype;

class EVAbsolutePriceScheduleType extends Datatype
{
    /**
     * Starting point in time of the EVEnergyOffer.
     */
    public string $timeAnchor;

    /**
     * Currency code according to ISO 4217.
     */
    public string $currency;

    /**
     * @var list<EVAbsolutePriceScheduleEntryType>
     */
    #[ListOf(EVAbsolutePriceScheduleEntryType::class)]
    public array $evAbsolutePriceScheduleEntries;

    /**
     * ISO 15118-20 URN of price algorithm: Power, PeakPower, StackedEnergy.
     */
    public string $priceAlgorithm;

    /**
     * This class does not get 'AdditionalProperties = false' in the schema generation, so it can be extended with arbitrary JSON properties to allow adding custom data.
     */
    public ?object $customData = null;

    /**
     * @param  list<EVAbsolutePriceScheduleEntryType>  $evAbsolutePriceScheduleEntries
     */
    public function __construct(
        string $timeAnchor,
        string $currency,
        array $evAbsolutePriceScheduleEntries,
        string $priceAlgorithm,
        ?object $customData = null,
    ) {
        $this->timeAnchor = $timeAnchor;
        $this->currency = $currency;
        $this->evAbsolutePriceScheduleEntries = $evAbsolutePriceScheduleEntries;
        $this->priceAlgorithm = $priceAlgorithm;
        $this->customData = $customData;
    }
}
