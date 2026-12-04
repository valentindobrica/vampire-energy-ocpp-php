<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V21\Datatypes;

use VampireEnergy\Ocpp\Datatype;

class TransactionLimitType extends Datatype
{
    /**
     * Maximum allowed cost of transaction in currency of tariff.
     */
    public ?float $maxCost = null;

    /**
     * Maximum allowed energy in Wh to charge in transaction.
     */
    public ?float $maxEnergy = null;

    /**
     * Maximum duration of transaction in seconds from start to end.
     */
    public ?int $maxTime = null;

    /**
     * Maximum State of Charge of EV in percentage.
     */
    public ?int $maxSoC = null;

    /**
     * This class does not get 'AdditionalProperties = false' in the schema generation, so it can be extended with arbitrary JSON properties to allow adding custom data.
     */
    public ?object $customData = null;

    public function __construct(
        ?float $maxCost = null,
        ?float $maxEnergy = null,
        ?int $maxTime = null,
        ?int $maxSoC = null,
        ?object $customData = null,
    ) {
        $this->maxCost = $maxCost;
        $this->maxEnergy = $maxEnergy;
        $this->maxTime = $maxTime;
        $this->maxSoC = $maxSoC;
        $this->customData = $customData;
    }
}
