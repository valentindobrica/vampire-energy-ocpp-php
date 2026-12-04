<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V21\Enums;

/**
 * Values of the MobilityNeedsMode field of a value in NotifyEVChargingNeedsRequest.
 */
enum MobilityNeedsMode: string
{
    case EVCC = 'EVCC';
    case EVCCSECC = 'EVCC_SECC';
}
