<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V16\Calls;

use VampireEnergy\Ocpp\Attributes\ListOf;
use VampireEnergy\Ocpp\Messages\Call;
use VampireEnergy\Ocpp\V16\Datatypes\MeterValue;

class MeterValues extends Call
{
    public int $connectorId;

    public ?int $transactionId = null;

    /**
     * @var list<MeterValue>
     */
    #[ListOf(MeterValue::class)]
    public array $meterValue;

    /**
     * @param  list<MeterValue>  $meterValue
     */
    public function __construct(
        int $connectorId,
        array $meterValue,
        ?int $transactionId = null,
        ?string $uniqueId = null,
    ) {
        parent::__construct($uniqueId);

        $this->connectorId = $connectorId;
        $this->transactionId = $transactionId;
        $this->meterValue = $meterValue;
    }
}
