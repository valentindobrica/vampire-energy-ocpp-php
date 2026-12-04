<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V201\Calls;

use VampireEnergy\Ocpp\Attributes\ListOf;
use VampireEnergy\Ocpp\Messages\Call;
use VampireEnergy\Ocpp\V201\Datatypes\SetMonitoringDataType;

class SetVariableMonitoring extends Call
{
    /**
     * This class does not get 'AdditionalProperties = false' in the schema generation, so it can be extended with arbitrary JSON properties to allow adding custom data.
     */
    public ?object $customData = null;

    /**
     * @var list<SetMonitoringDataType>
     */
    #[ListOf(SetMonitoringDataType::class)]
    public array $setMonitoringData;

    /**
     * @param  list<SetMonitoringDataType>  $setMonitoringData
     */
    public function __construct(array $setMonitoringData, ?object $customData = null, ?string $uniqueId = null)
    {
        parent::__construct($uniqueId);

        $this->customData = $customData;
        $this->setMonitoringData = $setMonitoringData;
    }
}
