<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V21\Datatypes;

use VampireEnergy\Ocpp\Attributes\ListOf;
use VampireEnergy\Ocpp\Datatype;

class EVPowerScheduleType extends Datatype
{
    /**
     * @var list<EVPowerScheduleEntryType>
     */
    #[ListOf(EVPowerScheduleEntryType::class)]
    public array $evPowerScheduleEntries;

    /**
     * The time that defines the starting point for the EVEnergyOffer.
     */
    public string $timeAnchor;

    /**
     * This class does not get 'AdditionalProperties = false' in the schema generation, so it can be extended with arbitrary JSON properties to allow adding custom data.
     */
    public ?object $customData = null;

    /**
     * @param  list<EVPowerScheduleEntryType>  $evPowerScheduleEntries
     */
    public function __construct(array $evPowerScheduleEntries, string $timeAnchor, ?object $customData = null)
    {
        $this->evPowerScheduleEntries = $evPowerScheduleEntries;
        $this->timeAnchor = $timeAnchor;
        $this->customData = $customData;
    }
}
