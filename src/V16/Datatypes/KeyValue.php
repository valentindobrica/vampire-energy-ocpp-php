<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V16\Datatypes;

use VampireEnergy\Ocpp\Datatype;

class KeyValue extends Datatype
{
    public string $key;

    public bool $readonly;

    public ?string $value = null;

    public function __construct(string $key, bool $readonly, ?string $value = null)
    {
        $this->key = $key;
        $this->readonly = $readonly;
        $this->value = $value;
    }
}
