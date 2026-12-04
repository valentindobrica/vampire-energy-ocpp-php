<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V201\Enums;

/**
 * Values of the Iso15118EVCertificateStatus field of a value in Get15118EVCertificateResponse.
 */
enum Iso15118EVCertificateStatus: string
{
    case Accepted = 'Accepted';
    case Failed = 'Failed';
}
