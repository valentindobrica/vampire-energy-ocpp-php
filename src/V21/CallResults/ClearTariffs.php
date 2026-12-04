<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V21\CallResults;

use VampireEnergy\Ocpp\Attributes\ListOf;
use VampireEnergy\Ocpp\Messages\CallResult;
use VampireEnergy\Ocpp\V21\Datatypes\ClearTariffsResultType;

class ClearTariffs extends CallResult
{
    /**
     * @var list<ClearTariffsResultType>
     */
    #[ListOf(ClearTariffsResultType::class)]
    public array $clearTariffsResult;

    /**
     * This class does not get 'AdditionalProperties = false' in the schema generation, so it can be extended with arbitrary JSON properties to allow adding custom data.
     */
    public ?object $customData = null;

    /**
     * @param  list<ClearTariffsResultType>  $clearTariffsResult
     */
    public function __construct(string $uniqueId, array $clearTariffsResult, ?object $customData = null)
    {
        parent::__construct($uniqueId);

        $this->clearTariffsResult = $clearTariffsResult;
        $this->customData = $customData;
    }
}
