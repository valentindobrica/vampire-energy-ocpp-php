<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V21\Calls;

use VampireEnergy\Ocpp\Attributes\ListOf;
use VampireEnergy\Ocpp\Messages\Call;
use VampireEnergy\Ocpp\V21\Datatypes\ComponentVariableType;
use VampireEnergy\Ocpp\V21\Enums\MonitoringCriterion;

class GetMonitoringReport extends Call
{
    /**
     * @var list<ComponentVariableType>|null
     */
    #[ListOf(ComponentVariableType::class)]
    public ?array $componentVariable = null;

    /**
     * The Id of the request.
     */
    public int $requestId;

    /**
     * This field contains criteria for components for which a monitoring report is requested
     *
     * @var list<MonitoringCriterion>|null
     */
    #[ListOf(MonitoringCriterion::class)]
    public ?array $monitoringCriteria = null;

    /**
     * This class does not get 'AdditionalProperties = false' in the schema generation, so it can be extended with arbitrary JSON properties to allow adding custom data.
     */
    public ?object $customData = null;

    /**
     * @param  list<ComponentVariableType>|null  $componentVariable
     * @param  list<MonitoringCriterion>|null  $monitoringCriteria
     */
    public function __construct(
        int $requestId,
        ?array $componentVariable = null,
        ?array $monitoringCriteria = null,
        ?object $customData = null,
        ?string $uniqueId = null,
    ) {
        parent::__construct($uniqueId);

        $this->componentVariable = $componentVariable;
        $this->requestId = $requestId;
        $this->monitoringCriteria = $monitoringCriteria;
        $this->customData = $customData;
    }
}
