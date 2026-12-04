<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V201\Datatypes;

use VampireEnergy\Ocpp\Datatype;
use VampireEnergy\Ocpp\V201\Enums\Data;

class VariableCharacteristicsType extends Datatype
{
    /**
     * This class does not get 'AdditionalProperties = false' in the schema generation, so it can be extended with arbitrary JSON properties to allow adding custom data.
     */
    public ?object $customData = null;

    /**
     * Unit of the variable. When the transmitted value has a unit, this field SHALL be included.
     */
    public ?string $unit = null;

    /**
     * Data type of this variable.
     */
    public Data $dataType;

    /**
     * Minimum possible value of this variable.
     */
    public ?float $minLimit = null;

    /**
     * Maximum possible value of this variable. When the datatype of this Variable is String, OptionList, SequenceList or MemberList, this field defines the maximum length of the (CSV) string.
     */
    public ?float $maxLimit = null;

    /**
     * Allowed values when variable is Option/Member/SequenceList.
     *
     * * OptionList: The (Actual) Variable value must be a single value from the reported (CSV) enumeration list.
     *
     * * MemberList: The (Actual) Variable value  may be an (unordered) (sub-)set of the reported (CSV) valid values list.
     *
     * * SequenceList: The (Actual) Variable value  may be an ordered (priority, etc)  (sub-)set of the reported (CSV) valid values.
     *
     * This is a comma separated list.
     *
     * The Configuration Variable <<configkey-configuration-value-size,ConfigurationValueSize>> can be used to limit SetVariableData.attributeValue and VariableCharacteristics.valueList. The max size of these values will always remain equal.
     */
    public ?string $valuesList = null;

    /**
     * Flag indicating if this variable supports monitoring.
     */
    public bool $supportsMonitoring;

    public function __construct(
        Data $dataType,
        bool $supportsMonitoring,
        ?object $customData = null,
        ?string $unit = null,
        ?float $minLimit = null,
        ?float $maxLimit = null,
        ?string $valuesList = null,
    ) {
        $this->customData = $customData;
        $this->unit = $unit;
        $this->dataType = $dataType;
        $this->minLimit = $minLimit;
        $this->maxLimit = $maxLimit;
        $this->valuesList = $valuesList;
        $this->supportsMonitoring = $supportsMonitoring;
    }
}
