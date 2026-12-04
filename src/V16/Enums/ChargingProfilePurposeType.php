<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V16\Enums;

/**
 * Values of the ChargingProfilePurposeType field of a value in ClearChargingProfile , RemoteStartTransaction , SetChargingProfile.
 */
enum ChargingProfilePurposeType: string
{
    case ChargePointMaxProfile = 'ChargePointMaxProfile';
    case TxDefaultProfile = 'TxDefaultProfile';
    case TxProfile = 'TxProfile';
}
