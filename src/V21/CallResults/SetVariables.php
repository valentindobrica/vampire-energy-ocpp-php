<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V21\CallResults;

use VampireEnergy\Ocpp\Attributes\ListOf;
use VampireEnergy\Ocpp\Messages\CallResult;
use VampireEnergy\Ocpp\V21\Datatypes\SetVariableResultType;

class SetVariables extends CallResult
{
    /**
     * @var list<SetVariableResultType>
     */
    #[ListOf(SetVariableResultType::class)]
    public array $setVariableResult;

    /**
     * This class does not get 'AdditionalProperties = false' in the schema generation, so it can be extended with arbitrary JSON properties to allow adding custom data.
     */
    public ?object $customData = null;

    /**
     * @param  list<SetVariableResultType>  $setVariableResult
     */
    public function __construct(string $uniqueId, array $setVariableResult, ?object $customData = null)
    {
        parent::__construct($uniqueId);

        $this->setVariableResult = $setVariableResult;
        $this->customData = $customData;
    }
}
