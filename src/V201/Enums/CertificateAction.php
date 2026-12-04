<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V201\Enums;

/**
 * Values of the CertificateAction field of a value in Get15118EVCertificateRequest.
 */
enum CertificateAction: string
{
    case Install = 'Install';
    case Update = 'Update';
}
