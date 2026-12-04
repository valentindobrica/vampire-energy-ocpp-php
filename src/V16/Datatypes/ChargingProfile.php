<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V16\Datatypes;

use VampireEnergy\Ocpp\Datatype;
use VampireEnergy\Ocpp\V16\Enums\ChargingProfileKindType;
use VampireEnergy\Ocpp\V16\Enums\ChargingProfilePurposeType;
use VampireEnergy\Ocpp\V16\Enums\RecurrencyKindType;

class ChargingProfile extends Datatype
{
    public int $chargingProfileId;

    public ?int $transactionId = null;

    public int $stackLevel;

    public ChargingProfilePurposeType $chargingProfilePurpose;

    public ChargingProfileKindType $chargingProfileKind;

    public ?RecurrencyKindType $recurrencyKind = null;

    public ?string $validFrom = null;

    public ?string $validTo = null;

    public ChargingSchedule $chargingSchedule;

    public function __construct(
        int $chargingProfileId,
        int $stackLevel,
        ChargingProfilePurposeType $chargingProfilePurpose,
        ChargingProfileKindType $chargingProfileKind,
        ChargingSchedule $chargingSchedule,
        ?int $transactionId = null,
        ?RecurrencyKindType $recurrencyKind = null,
        ?string $validFrom = null,
        ?string $validTo = null,
    ) {
        $this->chargingProfileId = $chargingProfileId;
        $this->transactionId = $transactionId;
        $this->stackLevel = $stackLevel;
        $this->chargingProfilePurpose = $chargingProfilePurpose;
        $this->chargingProfileKind = $chargingProfileKind;
        $this->recurrencyKind = $recurrencyKind;
        $this->validFrom = $validFrom;
        $this->validTo = $validTo;
        $this->chargingSchedule = $chargingSchedule;
    }
}
