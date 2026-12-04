<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V201\Enums;

/**
 * Values of the MonitoringBase field of a value in SetMonitoringBaseRequest.
 */
enum MonitoringBase: string
{
    case All = 'All';
    case FactoryDefault = 'FactoryDefault';
    case HardWiredOnly = 'HardWiredOnly';
}
