<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V21\CallResults;

use VampireEnergy\Ocpp\Attributes\ListOf;
use VampireEnergy\Ocpp\Messages\CallResult;
use VampireEnergy\Ocpp\V21\Datatypes\ConstantStreamDataType;

class GetPeriodicEventStream extends CallResult
{
    /**
     * @var list<ConstantStreamDataType>|null
     */
    #[ListOf(ConstantStreamDataType::class)]
    public ?array $constantStreamData = null;

    /**
     * This class does not get 'AdditionalProperties = false' in the schema generation, so it can be extended with arbitrary JSON properties to allow adding custom data.
     */
    public ?object $customData = null;

    /**
     * @param  list<ConstantStreamDataType>|null  $constantStreamData
     */
    public function __construct(string $uniqueId, ?array $constantStreamData = null, ?object $customData = null)
    {
        parent::__construct($uniqueId);

        $this->constantStreamData = $constantStreamData;
        $this->customData = $customData;
    }
}
