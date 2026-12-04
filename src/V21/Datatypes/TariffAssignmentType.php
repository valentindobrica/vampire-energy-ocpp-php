<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V21\Datatypes;

use VampireEnergy\Ocpp\Datatype;
use VampireEnergy\Ocpp\V21\Enums\TariffKind;

class TariffAssignmentType extends Datatype
{
    /**
     * Tariff id.
     */
    public string $tariffId;

    /**
     * Kind of tariff (driver/default)
     */
    public TariffKind $tariffKind;

    /**
     * Date/time when this tariff become active.
     */
    public ?string $validFrom = null;

    /**
     * @var list<int>|null
     */
    public ?array $evseIds = null;

    /**
     * IdTokens related to tariff
     *
     * @var list<string>|null
     */
    public ?array $idTokens = null;

    /**
     * This class does not get 'AdditionalProperties = false' in the schema generation, so it can be extended with arbitrary JSON properties to allow adding custom data.
     */
    public ?object $customData = null;

    /**
     * @param  list<int>|null  $evseIds
     * @param  list<string>|null  $idTokens
     */
    public function __construct(
        string $tariffId,
        TariffKind $tariffKind,
        ?string $validFrom = null,
        ?array $evseIds = null,
        ?array $idTokens = null,
        ?object $customData = null,
    ) {
        $this->tariffId = $tariffId;
        $this->tariffKind = $tariffKind;
        $this->validFrom = $validFrom;
        $this->evseIds = $evseIds;
        $this->idTokens = $idTokens;
        $this->customData = $customData;
    }
}
