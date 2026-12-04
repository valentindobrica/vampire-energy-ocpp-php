<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V21\Datatypes;

use VampireEnergy\Ocpp\Datatype;
use VampireEnergy\Ocpp\V21\Enums\Attribute;

class GetVariableDataType extends Datatype
{
    /**
     * Attribute type for which value is requested. When absent, default Actual is assumed.
     */
    public ?Attribute $attributeType = null;

    /**
     * A physical or logical component
     */
    public ComponentType $component;

    /**
     * Reference key to a component-variable.
     */
    public VariableType $variable;

    /**
     * This class does not get 'AdditionalProperties = false' in the schema generation, so it can be extended with arbitrary JSON properties to allow adding custom data.
     */
    public ?object $customData = null;

    public function __construct(
        ComponentType $component,
        VariableType $variable,
        ?Attribute $attributeType = null,
        ?object $customData = null,
    ) {
        $this->attributeType = $attributeType;
        $this->component = $component;
        $this->variable = $variable;
        $this->customData = $customData;
    }
}
