<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V21\Enums;

/**
 * Values of the PowerDuringCessation field of a value in ReportDERControlRequest , SetDERControlRequest.
 */
enum PowerDuringCessation: string
{
    case Active = 'Active';
    case Reactive = 'Reactive';
}
