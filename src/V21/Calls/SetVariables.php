<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V21\Calls;

use VampireEnergy\Ocpp\Attributes\ListOf;
use VampireEnergy\Ocpp\Messages\Call;
use VampireEnergy\Ocpp\V21\Datatypes\SetVariableDataType;

class SetVariables extends Call
{
    /**
     * @var list<SetVariableDataType>
     */
    #[ListOf(SetVariableDataType::class)]
    public array $setVariableData;

    /**
     * This class does not get 'AdditionalProperties = false' in the schema generation, so it can be extended with arbitrary JSON properties to allow adding custom data.
     */
    public ?object $customData = null;

    /**
     * @param  list<SetVariableDataType>  $setVariableData
     */
    public function __construct(array $setVariableData, ?object $customData = null, ?string $uniqueId = null)
    {
        parent::__construct($uniqueId);

        $this->setVariableData = $setVariableData;
        $this->customData = $customData;
    }
}
