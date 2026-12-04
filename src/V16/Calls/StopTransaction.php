<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V16\Calls;

use VampireEnergy\Ocpp\Attributes\ListOf;
use VampireEnergy\Ocpp\Messages\Call;
use VampireEnergy\Ocpp\V16\Datatypes\MeterValue;
use VampireEnergy\Ocpp\V16\Enums\Reason;

class StopTransaction extends Call
{
    public ?string $idTag = null;

    public int $meterStop;

    public string $timestamp;

    public int $transactionId;

    public ?Reason $reason = null;

    /**
     * @var list<MeterValue>|null
     */
    #[ListOf(MeterValue::class)]
    public ?array $transactionData = null;

    /**
     * @param  list<MeterValue>|null  $transactionData
     */
    public function __construct(
        int $meterStop,
        string $timestamp,
        int $transactionId,
        ?string $idTag = null,
        ?Reason $reason = null,
        ?array $transactionData = null,
        ?string $uniqueId = null,
    ) {
        parent::__construct($uniqueId);

        $this->idTag = $idTag;
        $this->meterStop = $meterStop;
        $this->timestamp = $timestamp;
        $this->transactionId = $transactionId;
        $this->reason = $reason;
        $this->transactionData = $transactionData;
    }
}
