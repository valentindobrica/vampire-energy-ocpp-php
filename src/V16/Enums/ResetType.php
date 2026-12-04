<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V16\Enums;

/**
 * Values of the ResetType field of a value in Reset.
 */
enum ResetType: string
{
    case Hard = 'Hard';
    case Soft = 'Soft';
}
