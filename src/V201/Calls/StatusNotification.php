<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V201\Calls;

use VampireEnergy\Ocpp\Messages\Call;
use VampireEnergy\Ocpp\V201\Enums\ConnectorStatus;

class StatusNotification extends Call
{
    /**
     * This class does not get 'AdditionalProperties = false' in the schema generation, so it can be extended with arbitrary JSON properties to allow adding custom data.
     */
    public ?object $customData = null;

    /**
     * The time for which the status is reported. If absent time of receipt of the message will be assumed.
     */
    public string $timestamp;

    /**
     * This contains the current status of the Connector.
     */
    public ConnectorStatus $connectorStatus;

    /**
     * The id of the EVSE to which the connector belongs for which the the status is reported.
     */
    public int $evseId;

    /**
     * The id of the connector within the EVSE for which the status is reported.
     */
    public int $connectorId;

    public function __construct(
        string $timestamp,
        ConnectorStatus $connectorStatus,
        int $evseId,
        int $connectorId,
        ?object $customData = null,
        ?string $uniqueId = null,
    ) {
        parent::__construct($uniqueId);

        $this->customData = $customData;
        $this->timestamp = $timestamp;
        $this->connectorStatus = $connectorStatus;
        $this->evseId = $evseId;
        $this->connectorId = $connectorId;
    }
}
