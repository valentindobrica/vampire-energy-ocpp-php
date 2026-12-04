<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V16\Enums;

/**
 * Values of the ValueFormat field of a value in MeterValues , StopTransaction.
 */
enum ValueFormat: string
{
    case Raw = 'Raw';
    case SignedData = 'SignedData';
}
