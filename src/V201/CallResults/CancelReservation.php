<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V201\CallResults;

use VampireEnergy\Ocpp\Messages\CallResult;
use VampireEnergy\Ocpp\V201\Datatypes\StatusInfoType;
use VampireEnergy\Ocpp\V201\Enums\CancelReservationStatus;

class CancelReservation extends CallResult
{
    /**
     * This class does not get 'AdditionalProperties = false' in the schema generation, so it can be extended with arbitrary JSON properties to allow adding custom data.
     */
    public ?object $customData = null;

    /**
     * This indicates the success or failure of the canceling of a reservation by CSMS.
     */
    public CancelReservationStatus $status;

    /**
     * Element providing more information about the status.
     */
    public ?StatusInfoType $statusInfo = null;

    public function __construct(
        string $uniqueId,
        CancelReservationStatus $status,
        ?object $customData = null,
        ?StatusInfoType $statusInfo = null,
    ) {
        parent::__construct($uniqueId);

        $this->customData = $customData;
        $this->status = $status;
        $this->statusInfo = $statusInfo;
    }
}
