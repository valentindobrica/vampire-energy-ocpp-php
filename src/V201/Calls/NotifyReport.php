<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V201\Calls;

use VampireEnergy\Ocpp\Attributes\ListOf;
use VampireEnergy\Ocpp\Messages\Call;
use VampireEnergy\Ocpp\V201\Datatypes\ReportDataType;

class NotifyReport extends Call
{
    /**
     * This class does not get 'AdditionalProperties = false' in the schema generation, so it can be extended with arbitrary JSON properties to allow adding custom data.
     */
    public ?object $customData = null;

    /**
     * The id of the GetReportRequest  or GetBaseReportRequest that requested this report
     */
    public int $requestId;

    /**
     * Timestamp of the moment this message was generated at the Charging Station.
     */
    public string $generatedAt;

    /**
     * @var list<ReportDataType>|null
     */
    #[ListOf(ReportDataType::class)]
    public ?array $reportData = null;

    /**
     * “to be continued” indicator. Indicates whether another part of the report follows in an upcoming notifyReportRequest message. Default value when omitted is false.
     */
    public ?bool $tbc = null;

    /**
     * Sequence number of this message. First message starts at 0.
     */
    public int $seqNo;

    /**
     * @param  list<ReportDataType>|null  $reportData
     */
    public function __construct(
        int $requestId,
        string $generatedAt,
        int $seqNo,
        ?object $customData = null,
        ?array $reportData = null,
        ?bool $tbc = null,
        ?string $uniqueId = null,
    ) {
        parent::__construct($uniqueId);

        $this->customData = $customData;
        $this->requestId = $requestId;
        $this->generatedAt = $generatedAt;
        $this->reportData = $reportData;
        $this->tbc = $tbc;
        $this->seqNo = $seqNo;
    }
}
