<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V21\Calls;

use VampireEnergy\Ocpp\Messages\Call;

class ClearVariableMonitoring extends Call
{
    /**
     * List of the monitors to be cleared, identified by there Id.
     *
     * @var list<int>
     */
    public array $id;

    /**
     * This class does not get 'AdditionalProperties = false' in the schema generation, so it can be extended with arbitrary JSON properties to allow adding custom data.
     */
    public ?object $customData = null;

    /**
     * @param  list<int>  $id
     */
    public function __construct(array $id, ?object $customData = null, ?string $uniqueId = null)
    {
        parent::__construct($uniqueId);

        $this->id = $id;
        $this->customData = $customData;
    }
}
