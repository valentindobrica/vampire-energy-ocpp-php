<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V201\Enums;

/**
 * Values of the GetCertificateStatus field of a value in GetCertificateStatusResponse.
 */
enum GetCertificateStatus: string
{
    case Accepted = 'Accepted';
    case Failed = 'Failed';
}
