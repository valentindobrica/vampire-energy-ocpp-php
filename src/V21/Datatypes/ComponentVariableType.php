<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V21\Datatypes;

use VampireEnergy\Ocpp\Datatype;

class ComponentVariableType extends Datatype
{
    /**
     * A physical or logical component
     */
    public ComponentType $component;

    /**
     * Reference key to a component-variable.
     */
    public ?VariableType $variable = null;

    /**
     * This class does not get 'AdditionalProperties = false' in the schema generation, so it can be extended with arbitrary JSON properties to allow adding custom data.
     */
    public ?object $customData = null;

    public function __construct(ComponentType $component, ?VariableType $variable = null, ?object $customData = null)
    {
        $this->component = $component;
        $this->variable = $variable;
        $this->customData = $customData;
    }
}
