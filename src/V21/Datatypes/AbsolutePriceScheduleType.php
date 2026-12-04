<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V21\Datatypes;

use VampireEnergy\Ocpp\Attributes\ListOf;
use VampireEnergy\Ocpp\Datatype;

class AbsolutePriceScheduleType extends Datatype
{
    /**
     * Starting point of price schedule.
     */
    public string $timeAnchor;

    /**
     * Unique ID of price schedule
     */
    public int $priceScheduleID;

    /**
     * Description of the price schedule.
     */
    public ?string $priceScheduleDescription = null;

    /**
     * Currency according to ISO 4217.
     */
    public string $currency;

    /**
     * String that indicates what language is used for the human readable strings in the price schedule. Based on ISO 639.
     */
    public string $language;

    /**
     * A string in URN notation which shall uniquely identify an algorithm that defines how to compute an energy fee sum for a specific power profile based on the EnergyFee information from the PriceRule elements.
     */
    public string $priceAlgorithm;

    /**
     * Part of ISO 15118-20 price schedule.
     */
    public ?RationalNumberType $minimumCost = null;

    /**
     * Part of ISO 15118-20 price schedule.
     */
    public ?RationalNumberType $maximumCost = null;

    /**
     * @var list<PriceRuleStackType>
     */
    #[ListOf(PriceRuleStackType::class)]
    public array $priceRuleStacks;

    /**
     * @var list<TaxRuleType>|null
     */
    #[ListOf(TaxRuleType::class)]
    public ?array $taxRules = null;

    /**
     * Part of ISO 15118-20 price schedule.
     */
    public ?OverstayRuleListType $overstayRuleList = null;

    /**
     * @var list<AdditionalSelectedServicesType>|null
     */
    #[ListOf(AdditionalSelectedServicesType::class)]
    public ?array $additionalSelectedServices = null;

    /**
     * This class does not get 'AdditionalProperties = false' in the schema generation, so it can be extended with arbitrary JSON properties to allow adding custom data.
     */
    public ?object $customData = null;

    /**
     * @param  list<PriceRuleStackType>  $priceRuleStacks
     * @param  list<TaxRuleType>|null  $taxRules
     * @param  list<AdditionalSelectedServicesType>|null  $additionalSelectedServices
     */
    public function __construct(
        string $timeAnchor,
        int $priceScheduleID,
        string $currency,
        string $language,
        string $priceAlgorithm,
        array $priceRuleStacks,
        ?string $priceScheduleDescription = null,
        ?RationalNumberType $minimumCost = null,
        ?RationalNumberType $maximumCost = null,
        ?array $taxRules = null,
        ?OverstayRuleListType $overstayRuleList = null,
        ?array $additionalSelectedServices = null,
        ?object $customData = null,
    ) {
        $this->timeAnchor = $timeAnchor;
        $this->priceScheduleID = $priceScheduleID;
        $this->priceScheduleDescription = $priceScheduleDescription;
        $this->currency = $currency;
        $this->language = $language;
        $this->priceAlgorithm = $priceAlgorithm;
        $this->minimumCost = $minimumCost;
        $this->maximumCost = $maximumCost;
        $this->priceRuleStacks = $priceRuleStacks;
        $this->taxRules = $taxRules;
        $this->overstayRuleList = $overstayRuleList;
        $this->additionalSelectedServices = $additionalSelectedServices;
        $this->customData = $customData;
    }
}
