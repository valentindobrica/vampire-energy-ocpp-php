<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V21\Datatypes;

use VampireEnergy\Ocpp\Datatype;
use VampireEnergy\Ocpp\V21\Enums\ClearMonitoringStatus;

class ClearMonitoringResultType extends Datatype
{
    /**
     * Result of the clear request for this monitor, identified by its Id.
     */
    public ClearMonitoringStatus $status;

    /**
     * Id of the monitor of which a clear was requested.
     */
    public int $id;

    /**
     * Element providing more information about the status.
     */
    public ?StatusInfoType $statusInfo = null;

    /**
     * This class does not get 'AdditionalProperties = false' in the schema generation, so it can be extended with arbitrary JSON properties to allow adding custom data.
     */
    public ?object $customData = null;

    public function __construct(
        ClearMonitoringStatus $status,
        int $id,
        ?StatusInfoType $statusInfo = null,
        ?object $customData = null,
    ) {
        $this->status = $status;
        $this->id = $id;
        $this->statusInfo = $statusInfo;
        $this->customData = $customData;
    }
}
