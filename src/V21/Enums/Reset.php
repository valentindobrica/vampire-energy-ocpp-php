<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V21\Enums;

/**
 * Values of the Reset field of a value in ResetRequest.
 */
enum Reset: string
{
    case Immediate = 'Immediate';
    case OnIdle = 'OnIdle';
    case ImmediateAndResume = 'ImmediateAndResume';
}
