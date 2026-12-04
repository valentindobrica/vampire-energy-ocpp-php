<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V21\Calls;

use VampireEnergy\Ocpp\Attributes\ListOf;
use VampireEnergy\Ocpp\Messages\Call;
use VampireEnergy\Ocpp\V21\Datatypes\MeterValueType;

class MeterValues extends Call
{
    /**
     * This contains a number (>0) designating an EVSE of the Charging Station. ‘0’ (zero) is used to designate the main power meter.
     */
    public int $evseId;

    /**
     * @var list<MeterValueType>
     */
    #[ListOf(MeterValueType::class)]
    public array $meterValue;

    /**
     * This class does not get 'AdditionalProperties = false' in the schema generation, so it can be extended with arbitrary JSON properties to allow adding custom data.
     */
    public ?object $customData = null;

    /**
     * @param  list<MeterValueType>  $meterValue
     */
    public function __construct(int $evseId, array $meterValue, ?object $customData = null, ?string $uniqueId = null)
    {
        parent::__construct($uniqueId);

        $this->evseId = $evseId;
        $this->meterValue = $meterValue;
        $this->customData = $customData;
    }
}
