<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V16\CallResults;

use VampireEnergy\Ocpp\Attributes\ListOf;
use VampireEnergy\Ocpp\Messages\CallResult;
use VampireEnergy\Ocpp\V16\Datatypes\KeyValue;

class GetConfiguration extends CallResult
{
    /**
     * @var list<KeyValue>|null
     */
    #[ListOf(KeyValue::class)]
    public ?array $configurationKey = null;

    /**
     * @var list<string>|null
     */
    public ?array $unknownKey = null;

    /**
     * @param  list<KeyValue>|null  $configurationKey
     * @param  list<string>|null  $unknownKey
     */
    public function __construct(string $uniqueId, ?array $configurationKey = null, ?array $unknownKey = null)
    {
        parent::__construct($uniqueId);

        $this->configurationKey = $configurationKey;
        $this->unknownKey = $unknownKey;
    }
}
