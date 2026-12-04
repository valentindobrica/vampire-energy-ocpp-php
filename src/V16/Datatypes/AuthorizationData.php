<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V16\Datatypes;

use VampireEnergy\Ocpp\Datatype;

class AuthorizationData extends Datatype
{
    public string $idTag;

    public ?IdTagInfo $idTagInfo = null;

    public function __construct(string $idTag, ?IdTagInfo $idTagInfo = null)
    {
        $this->idTag = $idTag;
        $this->idTagInfo = $idTagInfo;
    }
}
