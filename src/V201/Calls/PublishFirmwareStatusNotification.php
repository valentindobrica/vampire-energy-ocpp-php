<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V201\Calls;

use VampireEnergy\Ocpp\Messages\Call;
use VampireEnergy\Ocpp\V201\Enums\PublishFirmwareStatus;

class PublishFirmwareStatusNotification extends Call
{
    /**
     * This class does not get 'AdditionalProperties = false' in the schema generation, so it can be extended with arbitrary JSON properties to allow adding custom data.
     */
    public ?object $customData = null;

    /**
     * This contains the progress status of the publishfirmware
     * installation.
     */
    public PublishFirmwareStatus $status;

    /**
     * Required if status is Published. Can be multiple URI’s, if the Local Controller supports e.g. HTTP, HTTPS, and FTP.
     *
     * @var list<string>|null
     */
    public ?array $location = null;

    /**
     * The request id that was
     * provided in the
     * PublishFirmwareRequest which
     * triggered this action.
     */
    public ?int $requestId = null;

    /**
     * @param  list<string>|null  $location
     */
    public function __construct(
        PublishFirmwareStatus $status,
        ?object $customData = null,
        ?array $location = null,
        ?int $requestId = null,
        ?string $uniqueId = null,
    ) {
        parent::__construct($uniqueId);

        $this->customData = $customData;
        $this->status = $status;
        $this->location = $location;
        $this->requestId = $requestId;
    }
}
