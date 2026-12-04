<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V21\CallResults;

use VampireEnergy\Ocpp\Attributes\ListOf;
use VampireEnergy\Ocpp\Messages\CallResult;
use VampireEnergy\Ocpp\V21\Datatypes\StatusInfoType;
use VampireEnergy\Ocpp\V21\Datatypes\TariffAssignmentType;
use VampireEnergy\Ocpp\V21\Enums\TariffGetStatus;

class GetTariffs extends CallResult
{
    /**
     * Status of operation
     */
    public TariffGetStatus $status;

    /**
     * Element providing more information about the status.
     */
    public ?StatusInfoType $statusInfo = null;

    /**
     * @var list<TariffAssignmentType>|null
     */
    #[ListOf(TariffAssignmentType::class)]
    public ?array $tariffAssignments = null;

    /**
     * This class does not get 'AdditionalProperties = false' in the schema generation, so it can be extended with arbitrary JSON properties to allow adding custom data.
     */
    public ?object $customData = null;

    /**
     * @param  list<TariffAssignmentType>|null  $tariffAssignments
     */
    public function __construct(
        string $uniqueId,
        TariffGetStatus $status,
        ?StatusInfoType $statusInfo = null,
        ?array $tariffAssignments = null,
        ?object $customData = null,
    ) {
        parent::__construct($uniqueId);

        $this->status = $status;
        $this->statusInfo = $statusInfo;
        $this->tariffAssignments = $tariffAssignments;
        $this->customData = $customData;
    }
}
