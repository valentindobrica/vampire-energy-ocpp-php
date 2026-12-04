<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\Attributes;

use Attribute;
use BackedEnum;
use VampireEnergy\Ocpp\Datatype;

/**
 * Marks an array property as a list of Datatype objects or enum cases, so decoded JSON
 * arrays are hydrated into instances of $class.
 */
#[Attribute(Attribute::TARGET_PROPERTY)]
final class ListOf
{
    /**
     * @param  class-string<Datatype>|class-string<BackedEnum>  $class
     */
    public function __construct(public string $class) {}
}
