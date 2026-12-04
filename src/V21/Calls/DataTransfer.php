<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V21\Calls;

use VampireEnergy\Ocpp\Messages\Call;

class DataTransfer extends Call
{
    /**
     * May be used to indicate a specific message or implementation.
     */
    public ?string $messageId = null;

    public mixed $data = null;

    /**
     * This identifies the Vendor specific implementation
     */
    public string $vendorId;

    /**
     * This class does not get 'AdditionalProperties = false' in the schema generation, so it can be extended with arbitrary JSON properties to allow adding custom data.
     */
    public ?object $customData = null;

    public function __construct(
        string $vendorId,
        ?string $messageId = null,
        mixed $data = null,
        ?object $customData = null,
        ?string $uniqueId = null,
    ) {
        parent::__construct($uniqueId);

        $this->messageId = $messageId;
        $this->data = $data;
        $this->vendorId = $vendorId;
        $this->customData = $customData;
    }
}
