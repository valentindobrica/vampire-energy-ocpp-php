<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V21\Enums;

/**
 * Values of the VPN field of a value in SetNetworkProfileRequest.
 */
enum VPN: string
{
    case IKEv2 = 'IKEv2';
    case IPSec = 'IPSec';
    case L2TP = 'L2TP';
    case PPTP = 'PPTP';
}
