<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V201\Enums;

/**
 * Values of the InstallCertificateStatus field of a value in InstallCertificateResponse.
 */
enum InstallCertificateStatus: string
{
    case Accepted = 'Accepted';
    case Rejected = 'Rejected';
    case Failed = 'Failed';
}
