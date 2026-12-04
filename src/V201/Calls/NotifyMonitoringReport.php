<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V201\Calls;

use VampireEnergy\Ocpp\Attributes\ListOf;
use VampireEnergy\Ocpp\Messages\Call;
use VampireEnergy\Ocpp\V201\Datatypes\MonitoringDataType;

class NotifyMonitoringReport extends Call
{
    /**
     * This class does not get 'AdditionalProperties = false' in the schema generation, so it can be extended with arbitrary JSON properties to allow adding custom data.
     */
    public ?object $customData = null;

    /**
     * @var list<MonitoringDataType>|null
     */
    #[ListOf(MonitoringDataType::class)]
    public ?array $monitor = null;

    /**
     * The id of the GetMonitoringRequest that requested this report.
     */
    public int $requestId;

    /**
     * “to be continued” indicator. Indicates whether another part of the monitoringData follows in an upcoming notifyMonitoringReportRequest message. Default value when omitted is false.
     */
    public ?bool $tbc = null;

    /**
     * Sequence number of this message. First message starts at 0.
     */
    public int $seqNo;

    /**
     * Timestamp of the moment this message was generated at the Charging Station.
     */
    public string $generatedAt;

    /**
     * @param  list<MonitoringDataType>|null  $monitor
     */
    public function __construct(
        int $requestId,
        int $seqNo,
        string $generatedAt,
        ?object $customData = null,
        ?array $monitor = null,
        ?bool $tbc = null,
        ?string $uniqueId = null,
    ) {
        parent::__construct($uniqueId);

        $this->customData = $customData;
        $this->monitor = $monitor;
        $this->requestId = $requestId;
        $this->tbc = $tbc;
        $this->seqNo = $seqNo;
        $this->generatedAt = $generatedAt;
    }
}
