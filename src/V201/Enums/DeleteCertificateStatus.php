<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V201\Enums;

/**
 * Values of the DeleteCertificateStatus field of a value in DeleteCertificateResponse.
 */
enum DeleteCertificateStatus: string
{
    case Accepted = 'Accepted';
    case Failed = 'Failed';
    case NotFound = 'NotFound';
}
