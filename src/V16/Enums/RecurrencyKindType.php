<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V16\Enums;

/**
 * Values of the RecurrencyKindType field of a value in RemoteStartTransaction , SetChargingProfile.
 */
enum RecurrencyKindType: string
{
    case Daily = 'Daily';
    case Weekly = 'Weekly';
}
