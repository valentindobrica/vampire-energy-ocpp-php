<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V16\Datatypes;

use VampireEnergy\Ocpp\Datatype;

class FirmwareType extends Datatype
{
    public string $location;

    public string $retrieveDateTime;

    public ?string $installDateTime = null;

    public string $signingCertificate;

    public string $signature;

    public function __construct(
        string $location,
        string $retrieveDateTime,
        string $signingCertificate,
        string $signature,
        ?string $installDateTime = null,
    ) {
        $this->location = $location;
        $this->retrieveDateTime = $retrieveDateTime;
        $this->installDateTime = $installDateTime;
        $this->signingCertificate = $signingCertificate;
        $this->signature = $signature;
    }
}
