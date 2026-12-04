<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V21\Datatypes;

use VampireEnergy\Ocpp\Attributes\ListOf;
use VampireEnergy\Ocpp\Datatype;

class MonitoringDataType extends Datatype
{
    /**
     * A physical or logical component
     */
    public ComponentType $component;

    /**
     * Reference key to a component-variable.
     */
    public VariableType $variable;

    /**
     * @var list<VariableMonitoringType>
     */
    #[ListOf(VariableMonitoringType::class)]
    public array $variableMonitoring;

    /**
     * This class does not get 'AdditionalProperties = false' in the schema generation, so it can be extended with arbitrary JSON properties to allow adding custom data.
     */
    public ?object $customData = null;

    /**
     * @param  list<VariableMonitoringType>  $variableMonitoring
     */
    public function __construct(
        ComponentType $component,
        VariableType $variable,
        array $variableMonitoring,
        ?object $customData = null,
    ) {
        $this->component = $component;
        $this->variable = $variable;
        $this->variableMonitoring = $variableMonitoring;
        $this->customData = $customData;
    }
}
