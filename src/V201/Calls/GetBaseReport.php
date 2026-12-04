<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V201\Calls;

use VampireEnergy\Ocpp\Messages\Call;
use VampireEnergy\Ocpp\V201\Enums\ReportBase;

class GetBaseReport extends Call
{
    /**
     * This class does not get 'AdditionalProperties = false' in the schema generation, so it can be extended with arbitrary JSON properties to allow adding custom data.
     */
    public ?object $customData = null;

    /**
     * The Id of the request.
     */
    public int $requestId;

    /**
     * This field specifies the report base.
     */
    public ReportBase $reportBase;

    public function __construct(
        int $requestId,
        ReportBase $reportBase,
        ?object $customData = null,
        ?string $uniqueId = null,
    ) {
        parent::__construct($uniqueId);

        $this->customData = $customData;
        $this->requestId = $requestId;
        $this->reportBase = $reportBase;
    }
}
