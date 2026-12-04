<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V21\CallResults;

use VampireEnergy\Ocpp\Attributes\ListOf;
use VampireEnergy\Ocpp\Messages\CallResult;
use VampireEnergy\Ocpp\V21\Datatypes\ClearMonitoringResultType;

class ClearVariableMonitoring extends CallResult
{
    /**
     * @var list<ClearMonitoringResultType>
     */
    #[ListOf(ClearMonitoringResultType::class)]
    public array $clearMonitoringResult;

    /**
     * This class does not get 'AdditionalProperties = false' in the schema generation, so it can be extended with arbitrary JSON properties to allow adding custom data.
     */
    public ?object $customData = null;

    /**
     * @param  list<ClearMonitoringResultType>  $clearMonitoringResult
     */
    public function __construct(string $uniqueId, array $clearMonitoringResult, ?object $customData = null)
    {
        parent::__construct($uniqueId);

        $this->clearMonitoringResult = $clearMonitoringResult;
        $this->customData = $customData;
    }
}
