<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V21\Datatypes;

use VampireEnergy\Ocpp\Datatype;
use VampireEnergy\Ocpp\V21\Enums\Attribute;
use VampireEnergy\Ocpp\V21\Enums\GetVariableStatus;

class GetVariableResultType extends Datatype
{
    public GetVariableStatus $attributeStatus;

    /**
     * Element providing more information about the status.
     */
    public ?StatusInfoType $attributeStatusInfo = null;

    public ?Attribute $attributeType = null;

    /**
     * Value of requested attribute type of component-variable. This field can only be empty when the given status is NOT accepted.
     *
     * The Configuration Variable <<configkey-reporting-value-size,ReportingValueSize>> can be used to limit GetVariableResult.attributeValue, VariableAttribute.value and EventData.actualValue. The max size of these values will always remain equal.
     */
    public ?string $attributeValue = null;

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
        GetVariableStatus $attributeStatus,
        ComponentType $component,
        VariableType $variable,
        ?StatusInfoType $attributeStatusInfo = null,
        ?Attribute $attributeType = null,
        ?string $attributeValue = null,
        ?object $customData = null,
    ) {
        $this->attributeStatus = $attributeStatus;
        $this->attributeStatusInfo = $attributeStatusInfo;
        $this->attributeType = $attributeType;
        $this->attributeValue = $attributeValue;
        $this->component = $component;
        $this->variable = $variable;
        $this->customData = $customData;
    }
}
