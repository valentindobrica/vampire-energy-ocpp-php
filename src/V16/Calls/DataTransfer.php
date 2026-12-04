<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V16\Calls;

use VampireEnergy\Ocpp\Messages\Call;

class DataTransfer extends Call
{
    public string $vendorId;

    public ?string $messageId = null;

    public ?string $data = null;

    public function __construct(
        string $vendorId,
        ?string $messageId = null,
        ?string $data = null,
        ?string $uniqueId = null,
    ) {
        parent::__construct($uniqueId);

        $this->vendorId = $vendorId;
        $this->messageId = $messageId;
        $this->data = $data;
    }
}
