<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V21\Calls;

use VampireEnergy\Ocpp\Messages\Call;
use VampireEnergy\Ocpp\V21\Enums\ReportBase;

class GetBaseReport extends Call
{
    /**
     * The Id of the request.
     */
    public int $requestId;

    /**
     * This field specifies the report base.
     */
    public ReportBase $reportBase;

    /**
     * This class does not get 'AdditionalProperties = false' in the schema generation, so it can be extended with arbitrary JSON properties to allow adding custom data.
     */
    public ?object $customData = null;

    public function __construct(
        int $requestId,
        ReportBase $reportBase,
        ?object $customData = null,
        ?string $uniqueId = null,
    ) {
        parent::__construct($uniqueId);

        $this->requestId = $requestId;
        $this->reportBase = $reportBase;
        $this->customData = $customData;
    }
}
