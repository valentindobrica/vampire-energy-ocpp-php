<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V16\Calls;

use VampireEnergy\Ocpp\Messages\Call;

class BootNotification extends Call
{
    public string $chargePointVendor;

    public string $chargePointModel;

    public ?string $chargePointSerialNumber = null;

    public ?string $chargeBoxSerialNumber = null;

    public ?string $firmwareVersion = null;

    public ?string $iccid = null;

    public ?string $imsi = null;

    public ?string $meterType = null;

    public ?string $meterSerialNumber = null;

    public function __construct(
        string $chargePointVendor,
        string $chargePointModel,
        ?string $chargePointSerialNumber = null,
        ?string $chargeBoxSerialNumber = null,
        ?string $firmwareVersion = null,
        ?string $iccid = null,
        ?string $imsi = null,
        ?string $meterType = null,
        ?string $meterSerialNumber = null,
        ?string $uniqueId = null,
    ) {
        parent::__construct($uniqueId);

        $this->chargePointVendor = $chargePointVendor;
        $this->chargePointModel = $chargePointModel;
        $this->chargePointSerialNumber = $chargePointSerialNumber;
        $this->chargeBoxSerialNumber = $chargeBoxSerialNumber;
        $this->firmwareVersion = $firmwareVersion;
        $this->iccid = $iccid;
        $this->imsi = $imsi;
        $this->meterType = $meterType;
        $this->meterSerialNumber = $meterSerialNumber;
    }
}
