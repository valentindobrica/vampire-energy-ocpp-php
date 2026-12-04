<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V201\CallResults;

use VampireEnergy\Ocpp\Attributes\ListOf;
use VampireEnergy\Ocpp\Messages\CallResult;
use VampireEnergy\Ocpp\V201\Datatypes\GetVariableResultType;

class GetVariables extends CallResult
{
    /**
     * This class does not get 'AdditionalProperties = false' in the schema generation, so it can be extended with arbitrary JSON properties to allow adding custom data.
     */
    public ?object $customData = null;

    /**
     * @var list<GetVariableResultType>
     */
    #[ListOf(GetVariableResultType::class)]
    public array $getVariableResult;

    /**
     * @param  list<GetVariableResultType>  $getVariableResult
     */
    public function __construct(string $uniqueId, array $getVariableResult, ?object $customData = null)
    {
        parent::__construct($uniqueId);

        $this->customData = $customData;
        $this->getVariableResult = $getVariableResult;
    }
}
