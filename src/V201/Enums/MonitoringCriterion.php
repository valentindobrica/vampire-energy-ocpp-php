<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V201\Enums;

/**
 * Values of the MonitoringCriterion field of a value in GetMonitoringReportRequest.
 */
enum MonitoringCriterion: string
{
    case ThresholdMonitoring = 'ThresholdMonitoring';
    case DeltaMonitoring = 'DeltaMonitoring';
    case PeriodicMonitoring = 'PeriodicMonitoring';
}
