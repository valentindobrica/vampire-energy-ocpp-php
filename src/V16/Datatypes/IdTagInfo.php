<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V16\Datatypes;

use VampireEnergy\Ocpp\Datatype;
use VampireEnergy\Ocpp\V16\Enums\AuthorizationStatus;

class IdTagInfo extends Datatype
{
    public ?string $expiryDate = null;

    public ?string $parentIdTag = null;

    public AuthorizationStatus $status;

    public function __construct(AuthorizationStatus $status, ?string $expiryDate = null, ?string $parentIdTag = null)
    {
        $this->expiryDate = $expiryDate;
        $this->parentIdTag = $parentIdTag;
        $this->status = $status;
    }
}
