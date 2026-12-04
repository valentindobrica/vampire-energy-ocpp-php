<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V16\Calls;

use VampireEnergy\Ocpp\Messages\Call;
use VampireEnergy\Ocpp\V16\Enums\ChargePointErrorCode;
use VampireEnergy\Ocpp\V16\Enums\ChargePointStatus;

class StatusNotification extends Call
{
    public int $connectorId;

    public ChargePointErrorCode $errorCode;

    public ?string $info = null;

    public ChargePointStatus $status;

    public ?string $timestamp = null;

    public ?string $vendorId = null;

    public ?string $vendorErrorCode = null;

    public function __construct(
        int $connectorId,
        ChargePointErrorCode $errorCode,
        ChargePointStatus $status,
        ?string $info = null,
        ?string $timestamp = null,
        ?string $vendorId = null,
        ?string $vendorErrorCode = null,
        ?string $uniqueId = null,
    ) {
        parent::__construct($uniqueId);

        $this->connectorId = $connectorId;
        $this->errorCode = $errorCode;
        $this->info = $info;
        $this->status = $status;
        $this->timestamp = $timestamp;
        $this->vendorId = $vendorId;
        $this->vendorErrorCode = $vendorErrorCode;
    }
}
