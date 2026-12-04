<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V201\Enums;

/**
 * Values of the ChargingProfilePurpose field of a value in ClearChargingProfileRequest , GetChargingProfilesRequest , ReportChargingProfilesRequest , RequestStartTransactionRequest , SetChargingProfileRequest.
 */
enum ChargingProfilePurpose: string
{
    case ChargingStationExternalConstraints = 'ChargingStationExternalConstraints';
    case ChargingStationMaxProfile = 'ChargingStationMaxProfile';
    case TxDefaultProfile = 'TxDefaultProfile';
    case TxProfile = 'TxProfile';
}
