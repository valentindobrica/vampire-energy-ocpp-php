<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V201\Datatypes;

use VampireEnergy\Ocpp\Datatype;
use VampireEnergy\Ocpp\V201\Enums\Attribute;
use VampireEnergy\Ocpp\V201\Enums\SetVariableStatus;

class SetVariableResultType extends Datatype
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
     * Result status of setting the variable.
     */
    public SetVariableStatus $attributeStatus;

    /**
     * Element providing more information about the status.
     */
    public ?StatusInfoType $attributeStatusInfo = null;

    /**
     * A physical or logical component
     */
    public ComponentType $component;

    /**
     * Reference key to a component-variable.
     */
    public VariableType $variable;

    public function __construct(
        SetVariableStatus $attributeStatus,
        ComponentType $component,
        VariableType $variable,
        ?object $customData = null,
        ?Attribute $attributeType = null,
        ?StatusInfoType $attributeStatusInfo = null,
    ) {
        $this->customData = $customData;
        $this->attributeType = $attributeType;
        $this->attributeStatus = $attributeStatus;
        $this->attributeStatusInfo = $attributeStatusInfo;
        $this->component = $component;
        $this->variable = $variable;
    }
}
