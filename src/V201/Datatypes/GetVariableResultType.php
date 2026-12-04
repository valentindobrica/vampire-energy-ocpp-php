<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V201\Datatypes;

use VampireEnergy\Ocpp\Datatype;
use VampireEnergy\Ocpp\V201\Enums\Attribute;
use VampireEnergy\Ocpp\V201\Enums\GetVariableStatus;

class GetVariableResultType extends Datatype
{
    /**
     * This class does not get 'AdditionalProperties = false' in the schema generation, so it can be extended with arbitrary JSON properties to allow adding custom data.
     */
    public ?object $customData = null;

    /**
     * Element providing more information about the status.
     */
    public ?StatusInfoType $attributeStatusInfo = null;

    /**
     * Result status of getting the variable.
     */
    public GetVariableStatus $attributeStatus;

    /**
     * Attribute type for which value is requested. When absent, default Actual is assumed.
     */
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

    public function __construct(
        GetVariableStatus $attributeStatus,
        ComponentType $component,
        VariableType $variable,
        ?object $customData = null,
        ?StatusInfoType $attributeStatusInfo = null,
        ?Attribute $attributeType = null,
        ?string $attributeValue = null,
    ) {
        $this->customData = $customData;
        $this->attributeStatusInfo = $attributeStatusInfo;
        $this->attributeStatus = $attributeStatus;
        $this->attributeType = $attributeType;
        $this->attributeValue = $attributeValue;
        $this->component = $component;
        $this->variable = $variable;
    }
}
