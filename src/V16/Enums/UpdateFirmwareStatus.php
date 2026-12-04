<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V16\Enums;

/**
 * Values of the UpdateFirmwareStatus field of a value in SignedUpdateFirmwareResponse.
 */
enum UpdateFirmwareStatus: string
{
    case Accepted = 'Accepted';
    case Rejected = 'Rejected';
    case AcceptedCanceled = 'AcceptedCanceled';
    case InvalidCertificate = 'InvalidCertificate';
    case RevokedCertificate = 'RevokedCertificate';
}
