<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V201\Calls;

use VampireEnergy\Ocpp\Attributes\ListOf;
use VampireEnergy\Ocpp\Messages\Call;
use VampireEnergy\Ocpp\V201\Datatypes\GetVariableDataType;

class GetVariables extends Call
{
    /**
     * This class does not get 'AdditionalProperties = false' in the schema generation, so it can be extended with arbitrary JSON properties to allow adding custom data.
     */
    public ?object $customData = null;

    /**
     * @var list<GetVariableDataType>
     */
    #[ListOf(GetVariableDataType::class)]
    public array $getVariableData;

    /**
     * @param  list<GetVariableDataType>  $getVariableData
     */
    public function __construct(array $getVariableData, ?object $customData = null, ?string $uniqueId = null)
    {
        parent::__construct($uniqueId);

        $this->customData = $customData;
        $this->getVariableData = $getVariableData;
    }
}
