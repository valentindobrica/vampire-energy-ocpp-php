<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V21\Calls;

use VampireEnergy\Ocpp\Messages\Call;
use VampireEnergy\Ocpp\V21\Datatypes\PeriodicEventStreamParamsType;

class AdjustPeriodicEventStream extends Call
{
    public int $id;

    public PeriodicEventStreamParamsType $params;

    /**
     * This class does not get 'AdditionalProperties = false' in the schema generation, so it can be extended with arbitrary JSON properties to allow adding custom data.
     */
    public ?object $customData = null;

    public function __construct(
        int $id,
        PeriodicEventStreamParamsType $params,
        ?object $customData = null,
        ?string $uniqueId = null,
    ) {
        parent::__construct($uniqueId);

        $this->id = $id;
        $this->params = $params;
        $this->customData = $customData;
    }
}
