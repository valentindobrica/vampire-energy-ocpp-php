<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V201\Datatypes;

use VampireEnergy\Ocpp\Datatype;
use VampireEnergy\Ocpp\V201\Enums\EnergyTransferMode;

class ChargingNeedsType extends Datatype
{
    /**
     * This class does not get 'AdditionalProperties = false' in the schema generation, so it can be extended with arbitrary JSON properties to allow adding custom data.
     */
    public ?object $customData = null;

    /**
     * AC_ Charging_ Parameters
     * urn:x-oca:ocpp:uid:2:233250
     * EV AC charging parameters.
     */
    public ?ACChargingParametersType $acChargingParameters = null;

    /**
     * DC_ Charging_ Parameters
     * urn:x-oca:ocpp:uid:2:233251
     * EV DC charging parameters
     */
    public ?DCChargingParametersType $dcChargingParameters = null;

    /**
     * Charging_ Needs. Requested. Energy_ Transfer_ Mode_ Code
     * urn:x-oca:ocpp:uid:1:569209
     * Mode of energy transfer requested by the EV.
     */
    public EnergyTransferMode $requestedEnergyTransfer;

    /**
     * Charging_ Needs. Departure_ Time. Date_ Time
     * urn:x-oca:ocpp:uid:1:569223
     * Estimated departure time of the EV.
     */
    public ?string $departureTime = null;

    public function __construct(
        EnergyTransferMode $requestedEnergyTransfer,
        ?object $customData = null,
        ?ACChargingParametersType $acChargingParameters = null,
        ?DCChargingParametersType $dcChargingParameters = null,
        ?string $departureTime = null,
    ) {
        $this->customData = $customData;
        $this->acChargingParameters = $acChargingParameters;
        $this->dcChargingParameters = $dcChargingParameters;
        $this->requestedEnergyTransfer = $requestedEnergyTransfer;
        $this->departureTime = $departureTime;
    }
}
