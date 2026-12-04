<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V201\Calls;

use VampireEnergy\Ocpp\Attributes\ListOf;
use VampireEnergy\Ocpp\Messages\Call;
use VampireEnergy\Ocpp\V201\Datatypes\SetVariableDataType;

class SetVariables extends Call
{
    /**
     * This class does not get 'AdditionalProperties = false' in the schema generation, so it can be extended with arbitrary JSON properties to allow adding custom data.
     */
    public ?object $customData = null;

    /**
     * @var list<SetVariableDataType>
     */
    #[ListOf(SetVariableDataType::class)]
    public array $setVariableData;

    /**
     * @param  list<SetVariableDataType>  $setVariableData
     */
    public function __construct(array $setVariableData, ?object $customData = null, ?string $uniqueId = null)
    {
        parent::__construct($uniqueId);

        $this->customData = $customData;
        $this->setVariableData = $setVariableData;
    }
}
