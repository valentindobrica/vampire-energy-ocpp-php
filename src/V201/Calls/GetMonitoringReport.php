<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V201\Calls;

use VampireEnergy\Ocpp\Attributes\ListOf;
use VampireEnergy\Ocpp\Messages\Call;
use VampireEnergy\Ocpp\V201\Datatypes\ComponentVariableType;
use VampireEnergy\Ocpp\V201\Enums\MonitoringCriterion;

class GetMonitoringReport extends Call
{
    /**
     * This class does not get 'AdditionalProperties = false' in the schema generation, so it can be extended with arbitrary JSON properties to allow adding custom data.
     */
    public ?object $customData = null;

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
     * @param  list<ComponentVariableType>|null  $componentVariable
     * @param  list<MonitoringCriterion>|null  $monitoringCriteria
     */
    public function __construct(
        int $requestId,
        ?object $customData = null,
        ?array $componentVariable = null,
        ?array $monitoringCriteria = null,
        ?string $uniqueId = null,
    ) {
        parent::__construct($uniqueId);

        $this->customData = $customData;
        $this->componentVariable = $componentVariable;
        $this->requestId = $requestId;
        $this->monitoringCriteria = $monitoringCriteria;
    }
}
