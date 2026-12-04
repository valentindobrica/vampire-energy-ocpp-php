<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V201\Datatypes;

use VampireEnergy\Ocpp\Datatype;
use VampireEnergy\Ocpp\V201\Enums\Attribute;

class SetVariableDataType extends Datatype
{
    /**
     * This class does not get 'AdditionalProperties = false' in the schema generation, so it can be extended with arbitrary JSON properties to allow adding custom data.
     */
    public ?object $customData = null;

    /**
     * Type of attribute: Actual, Target, MinSet, MaxSet. Default is Actual when omitted.
     */
    public ?Attribute $attributeType = null;

    /**
     * Value to be assigned to attribute of variable.
     *
     * The Configuration Variable <<configkey-configuration-value-size,ConfigurationValueSize>> can be used to limit SetVariableData.attributeValue and VariableCharacteristics.valueList. The max size of these values will always remain equal.
     */
    public string $attributeValue;

    /**
     * A physical or logical component
     */
    public ComponentType $component;

    /**
     * Reference key to a component-variable.
     */
    public VariableType $variable;

    public function __construct(
        string $attributeValue,
        ComponentType $component,
        VariableType $variable,
        ?object $customData = null,
        ?Attribute $attributeType = null,
    ) {
        $this->customData = $customData;
        $this->attributeType = $attributeType;
        $this->attributeValue = $attributeValue;
        $this->component = $component;
        $this->variable = $variable;
    }
}
