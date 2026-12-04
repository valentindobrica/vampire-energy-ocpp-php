<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V201\Calls;

use VampireEnergy\Ocpp\Messages\Call;
use VampireEnergy\Ocpp\V201\Enums\MonitoringBase;

class SetMonitoringBase extends Call
{
    /**
     * This class does not get 'AdditionalProperties = false' in the schema generation, so it can be extended with arbitrary JSON properties to allow adding custom data.
     */
    public ?object $customData = null;

    /**
     * Specify which monitoring base will be set
     */
    public MonitoringBase $monitoringBase;

    public function __construct(MonitoringBase $monitoringBase, ?object $customData = null, ?string $uniqueId = null)
    {
        parent::__construct($uniqueId);

        $this->customData = $customData;
        $this->monitoringBase = $monitoringBase;
    }
}
