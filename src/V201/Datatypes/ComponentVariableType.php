<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V201\Datatypes;

use VampireEnergy\Ocpp\Datatype;

class ComponentVariableType extends Datatype
{
    /**
     * This class does not get 'AdditionalProperties = false' in the schema generation, so it can be extended with arbitrary JSON properties to allow adding custom data.
     */
    public ?object $customData = null;

    /**
     * A physical or logical component
     */
    public ComponentType $component;

    /**
     * Reference key to a component-variable.
     */
    public ?VariableType $variable = null;

    public function __construct(ComponentType $component, ?object $customData = null, ?VariableType $variable = null)
    {
        $this->customData = $customData;
        $this->component = $component;
        $this->variable = $variable;
    }
}
