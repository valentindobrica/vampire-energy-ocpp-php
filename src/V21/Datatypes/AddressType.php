<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V21\Datatypes;

use VampireEnergy\Ocpp\Datatype;

class AddressType extends Datatype
{
    /**
     * Name of person/company
     */
    public string $name;

    /**
     * Address line 1
     */
    public string $address1;

    /**
     * Address line 2
     */
    public ?string $address2 = null;

    /**
     * City
     */
    public string $city;

    /**
     * Postal code
     */
    public ?string $postalCode = null;

    /**
     * Country name
     */
    public string $country;

    /**
     * This class does not get 'AdditionalProperties = false' in the schema generation, so it can be extended with arbitrary JSON properties to allow adding custom data.
     */
    public ?object $customData = null;

    public function __construct(
        string $name,
        string $address1,
        string $city,
        string $country,
        ?string $address2 = null,
        ?string $postalCode = null,
        ?object $customData = null,
    ) {
        $this->name = $name;
        $this->address1 = $address1;
        $this->address2 = $address2;
        $this->city = $city;
        $this->postalCode = $postalCode;
        $this->country = $country;
        $this->customData = $customData;
    }
}
