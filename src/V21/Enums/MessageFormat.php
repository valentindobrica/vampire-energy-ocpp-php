<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V21\Enums;

/**
 * Values of the MessageFormat field of a value in AuthorizeResponse , ChangeTransactionTariffRequest , NotifyDisplayMessagesRequest , SendLocalListRequest , SetDefaultTariffRequest , SetDisplayMessageRequest , TransactionEventResponse.
 */
enum MessageFormat: string
{
    case ASCII = 'ASCII';
    case HTML = 'HTML';
    case URI = 'URI';
    case UTF8 = 'UTF8';
    case QRCODE = 'QRCODE';
}
