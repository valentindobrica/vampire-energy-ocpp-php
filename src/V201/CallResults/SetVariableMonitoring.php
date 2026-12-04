<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V201\CallResults;

use VampireEnergy\Ocpp\Attributes\ListOf;
use VampireEnergy\Ocpp\Messages\CallResult;
use VampireEnergy\Ocpp\V201\Datatypes\SetMonitoringResultType;

class SetVariableMonitoring extends CallResult
{
    /**
     * This class does not get 'AdditionalProperties = false' in the schema generation, so it can be extended with arbitrary JSON properties to allow adding custom data.
     */
    public ?object $customData = null;

    /**
     * @var list<SetMonitoringResultType>
     */
    #[ListOf(SetMonitoringResultType::class)]
    public array $setMonitoringResult;

    /**
     * @param  list<SetMonitoringResultType>  $setMonitoringResult
     */
    public function __construct(string $uniqueId, array $setMonitoringResult, ?object $customData = null)
    {
        parent::__construct($uniqueId);

        $this->customData = $customData;
        $this->setMonitoringResult = $setMonitoringResult;
    }
}
