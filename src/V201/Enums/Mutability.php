<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V201\Enums;

/**
 * Values of the Mutability field of a value in NotifyReportRequest.
 */
enum Mutability: string
{
    case ReadOnly = 'ReadOnly';
    case WriteOnly = 'WriteOnly';
    case ReadWrite = 'ReadWrite';
}
