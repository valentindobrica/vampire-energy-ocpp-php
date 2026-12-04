<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V201\Enums;

/**
 * Values of the GenericStatus field of a value in GetCompositeScheduleResponse , NotifyEVChargingScheduleResponse , PublishFirmwareResponse , SetMonitoringLevelResponse , SignCertificateResponse.
 */
enum GenericStatus: string
{
    case Accepted = 'Accepted';
    case Rejected = 'Rejected';
}
