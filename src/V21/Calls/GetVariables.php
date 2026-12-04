<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V21\Calls;

use VampireEnergy\Ocpp\Attributes\ListOf;
use VampireEnergy\Ocpp\Messages\Call;
use VampireEnergy\Ocpp\V21\Datatypes\GetVariableDataType;

class GetVariables extends Call
{
    /**
     * @var list<GetVariableDataType>
     */
    #[ListOf(GetVariableDataType::class)]
    public array $getVariableData;

    /**
     * This class does not get 'AdditionalProperties = false' in the schema generation, so it can be extended with arbitrary JSON properties to allow adding custom data.
     */
    public ?object $customData = null;

    /**
     * @param  list<GetVariableDataType>  $getVariableData
     */
    public function __construct(array $getVariableData, ?object $customData = null, ?string $uniqueId = null)
    {
        parent::__construct($uniqueId);

        $this->getVariableData = $getVariableData;
        $this->customData = $customData;
    }
}
