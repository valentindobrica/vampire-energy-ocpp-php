<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V21\Datatypes;

use VampireEnergy\Ocpp\Datatype;

class EVEnergyOfferType extends Datatype
{
    /**
     * *(2.1)* Price schedule of EV energy offer.
     */
    public ?EVAbsolutePriceScheduleType $evAbsolutePriceSchedule = null;

    /**
     * *(2.1)* Schedule of EV energy offer.
     */
    public EVPowerScheduleType $evPowerSchedule;

    /**
     * This class does not get 'AdditionalProperties = false' in the schema generation, so it can be extended with arbitrary JSON properties to allow adding custom data.
     */
    public ?object $customData = null;

    public function __construct(
        EVPowerScheduleType $evPowerSchedule,
        ?EVAbsolutePriceScheduleType $evAbsolutePriceSchedule = null,
        ?object $customData = null,
    ) {
        $this->evAbsolutePriceSchedule = $evAbsolutePriceSchedule;
        $this->evPowerSchedule = $evPowerSchedule;
        $this->customData = $customData;
    }
}
