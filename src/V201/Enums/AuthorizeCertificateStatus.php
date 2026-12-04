<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V201\Enums;

/**
 * Values of the AuthorizeCertificateStatus field of a value in AuthorizeResponse.
 */
enum AuthorizeCertificateStatus: string
{
    case Accepted = 'Accepted';
    case SignatureError = 'SignatureError';
    case CertificateExpired = 'CertificateExpired';
    case CertificateRevoked = 'CertificateRevoked';
    case NoCertificateAvailable = 'NoCertificateAvailable';
    case CertChainError = 'CertChainError';
    case ContractCancelled = 'ContractCancelled';
}
