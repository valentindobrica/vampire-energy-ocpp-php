<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V16\Enums;

/**
 * Values of the GenericStatus field of a value in SignCertificateResponse.
 */
enum GenericStatus: string
{
    case Accepted = 'Accepted';
    case Rejected = 'Rejected';
}
