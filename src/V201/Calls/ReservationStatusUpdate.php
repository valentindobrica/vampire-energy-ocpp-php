<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V201\Calls;

use VampireEnergy\Ocpp\Messages\Call;
use VampireEnergy\Ocpp\V201\Enums\ReservationUpdateStatus;

class ReservationStatusUpdate extends Call
{
    /**
     * This class does not get 'AdditionalProperties = false' in the schema generation, so it can be extended with arbitrary JSON properties to allow adding custom data.
     */
    public ?object $customData = null;

    /**
     * The ID of the reservation.
     */
    public int $reservationId;

    /**
     * The updated reservation status.
     */
    public ReservationUpdateStatus $reservationUpdateStatus;

    public function __construct(
        int $reservationId,
        ReservationUpdateStatus $reservationUpdateStatus,
        ?object $customData = null,
        ?string $uniqueId = null,
    ) {
        parent::__construct($uniqueId);

        $this->customData = $customData;
        $this->reservationId = $reservationId;
        $this->reservationUpdateStatus = $reservationUpdateStatus;
    }
}
