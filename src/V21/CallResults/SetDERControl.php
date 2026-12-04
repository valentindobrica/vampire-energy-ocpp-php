<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V21\CallResults;

use VampireEnergy\Ocpp\Messages\CallResult;
use VampireEnergy\Ocpp\V21\Datatypes\StatusInfoType;
use VampireEnergy\Ocpp\V21\Enums\DERControlStatus;

class SetDERControl extends CallResult
{
    /**
     * Result of operation.
     */
    public DERControlStatus $status;

    /**
     * Element providing more information about the status.
     */
    public ?StatusInfoType $statusInfo = null;

    /**
     * List of controlIds that are superseded as a result of setting this control.
     *
     * @var list<string>|null
     */
    public ?array $supersededIds = null;

    /**
     * This class does not get 'AdditionalProperties = false' in the schema generation, so it can be extended with arbitrary JSON properties to allow adding custom data.
     */
    public ?object $customData = null;

    /**
     * @param  list<string>|null  $supersededIds
     */
    public function __construct(
        string $uniqueId,
        DERControlStatus $status,
        ?StatusInfoType $statusInfo = null,
        ?array $supersededIds = null,
        ?object $customData = null,
    ) {
        parent::__construct($uniqueId);

        $this->status = $status;
        $this->statusInfo = $statusInfo;
        $this->supersededIds = $supersededIds;
        $this->customData = $customData;
    }
}
