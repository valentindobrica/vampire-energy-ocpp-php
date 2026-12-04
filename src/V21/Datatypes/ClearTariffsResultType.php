<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V21\Datatypes;

use VampireEnergy\Ocpp\Datatype;
use VampireEnergy\Ocpp\V21\Enums\TariffClearStatus;

class ClearTariffsResultType extends Datatype
{
    /**
     * Element providing more information about the status.
     */
    public ?StatusInfoType $statusInfo = null;

    /**
     * Id of tariff for which _status_ is reported. If no tariffs were found, then this field is absent, and _status_ will be `NoTariff`.
     */
    public ?string $tariffId = null;

    public TariffClearStatus $status;

    /**
     * This class does not get 'AdditionalProperties = false' in the schema generation, so it can be extended with arbitrary JSON properties to allow adding custom data.
     */
    public ?object $customData = null;

    public function __construct(
        TariffClearStatus $status,
        ?StatusInfoType $statusInfo = null,
        ?string $tariffId = null,
        ?object $customData = null,
    ) {
        $this->statusInfo = $statusInfo;
        $this->tariffId = $tariffId;
        $this->status = $status;
        $this->customData = $customData;
    }
}
