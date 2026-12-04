<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V201\Calls;

use VampireEnergy\Ocpp\Messages\Call;

class ClearVariableMonitoring extends Call
{
    /**
     * This class does not get 'AdditionalProperties = false' in the schema generation, so it can be extended with arbitrary JSON properties to allow adding custom data.
     */
    public ?object $customData = null;

    /**
     * List of the monitors to be cleared, identified by there Id.
     *
     * @var list<int>
     */
    public array $id;

    /**
     * @param  list<int>  $id
     */
    public function __construct(array $id, ?object $customData = null, ?string $uniqueId = null)
    {
        parent::__construct($uniqueId);

        $this->customData = $customData;
        $this->id = $id;
    }
}
