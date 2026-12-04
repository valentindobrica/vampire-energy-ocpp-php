<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V16\Enums;

/**
 * Values of the UpdateType field of a value in SendLocalList.
 */
enum UpdateType: string
{
    case Differential = 'Differential';
    case Full = 'Full';
}
