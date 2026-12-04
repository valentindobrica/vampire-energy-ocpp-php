<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V201\Calls;

use VampireEnergy\Ocpp\Messages\Call;

class UnpublishFirmware extends Call
{
    /**
     * This class does not get 'AdditionalProperties = false' in the schema generation, so it can be extended with arbitrary JSON properties to allow adding custom data.
     */
    public ?object $customData = null;

    /**
     * The MD5 checksum over the entire firmware file as a hexadecimal string of length 32.
     */
    public string $checksum;

    public function __construct(string $checksum, ?object $customData = null, ?string $uniqueId = null)
    {
        parent::__construct($uniqueId);

        $this->customData = $customData;
        $this->checksum = $checksum;
    }
}
