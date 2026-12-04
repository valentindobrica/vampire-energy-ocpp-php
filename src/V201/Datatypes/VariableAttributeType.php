<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V201\Datatypes;

use VampireEnergy\Ocpp\Datatype;
use VampireEnergy\Ocpp\V201\Enums\Attribute;
use VampireEnergy\Ocpp\V201\Enums\Mutability;

class VariableAttributeType extends Datatype
{
    /**
     * This class does not get 'AdditionalProperties = false' in the schema generation, so it can be extended with arbitrary JSON properties to allow adding custom data.
     */
    public ?object $customData = null;

    /**
     * Attribute: Actual, MinSet, MaxSet, etc.
     * Defaults to Actual if absent.
     */
    public ?Attribute $type = null;

    /**
     * Value of the attribute. May only be omitted when mutability is set to 'WriteOnly'.
     *
     * The Configuration Variable <<configkey-reporting-value-size,ReportingValueSize>> can be used to limit GetVariableResult.attributeValue, VariableAttribute.value and EventData.actualValue. The max size of these values will always remain equal.
     */
    public ?string $value = null;

    /**
     * Defines the mutability of this attribute. Default is ReadWrite when omitted.
     */
    public ?Mutability $mutability = null;

    /**
     * If true, value will be persistent across system reboots or power down. Default when omitted is false.
     */
    public ?bool $persistent = null;

    /**
     * If true, value that will never be changed by the Charging Station at runtime. Default when omitted is false.
     */
    public ?bool $constant = null;

    public function __construct(
        ?object $customData = null,
        ?Attribute $type = null,
        ?string $value = null,
        ?Mutability $mutability = null,
        ?bool $persistent = null,
        ?bool $constant = null,
    ) {
        $this->customData = $customData;
        $this->type = $type;
        $this->value = $value;
        $this->mutability = $mutability;
        $this->persistent = $persistent;
        $this->constant = $constant;
    }
}
