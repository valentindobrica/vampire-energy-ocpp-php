<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V201\Datatypes;

use VampireEnergy\Ocpp\Datatype;
use VampireEnergy\Ocpp\V201\Enums\ChargingLimitSource;

class ChargingLimitType extends Datatype
{
    /**
     * This class does not get 'AdditionalProperties = false' in the schema generation, so it can be extended with arbitrary JSON properties to allow adding custom data.
     */
    public ?object $customData = null;

    /**
     * Charging_ Limit. Charging_ Limit_ Source. Charging_ Limit_ Source_ Code
     * urn:x-enexis:ecdm:uid:1:570845
     * Represents the source of the charging limit.
     */
    public ChargingLimitSource $chargingLimitSource;

    /**
     * Charging_ Limit. Is_ Grid_ Critical. Indicator
     * urn:x-enexis:ecdm:uid:1:570847
     * Indicates whether the charging limit is critical for the grid.
     */
    public ?bool $isGridCritical = null;

    public function __construct(
        ChargingLimitSource $chargingLimitSource,
        ?object $customData = null,
        ?bool $isGridCritical = null,
    ) {
        $this->customData = $customData;
        $this->chargingLimitSource = $chargingLimitSource;
        $this->isGridCritical = $isGridCritical;
    }
}
