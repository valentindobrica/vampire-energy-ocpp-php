<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V201\CallResults;

use VampireEnergy\Ocpp\Attributes\ListOf;
use VampireEnergy\Ocpp\Messages\CallResult;
use VampireEnergy\Ocpp\V201\Datatypes\ClearMonitoringResultType;

class ClearVariableMonitoring extends CallResult
{
    /**
     * This class does not get 'AdditionalProperties = false' in the schema generation, so it can be extended with arbitrary JSON properties to allow adding custom data.
     */
    public ?object $customData = null;

    /**
     * @var list<ClearMonitoringResultType>
     */
    #[ListOf(ClearMonitoringResultType::class)]
    public array $clearMonitoringResult;

    /**
     * @param  list<ClearMonitoringResultType>  $clearMonitoringResult
     */
    public function __construct(string $uniqueId, array $clearMonitoringResult, ?object $customData = null)
    {
        parent::__construct($uniqueId);

        $this->customData = $customData;
        $this->clearMonitoringResult = $clearMonitoringResult;
    }
}
