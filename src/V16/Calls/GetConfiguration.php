<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V16\Calls;

use VampireEnergy\Ocpp\Messages\Call;

class GetConfiguration extends Call
{
    /**
     * @var list<string>|null
     */
    public ?array $key = null;

    /**
     * @param  list<string>|null  $key
     */
    public function __construct(?array $key = null, ?string $uniqueId = null)
    {
        parent::__construct($uniqueId);

        $this->key = $key;
    }
}
