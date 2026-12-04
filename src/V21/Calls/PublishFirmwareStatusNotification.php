<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V21\Calls;

use VampireEnergy\Ocpp\Messages\Call;
use VampireEnergy\Ocpp\V21\Datatypes\StatusInfoType;
use VampireEnergy\Ocpp\V21\Enums\PublishFirmwareStatus;

class PublishFirmwareStatusNotification extends Call
{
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
     * Element providing more information about the status.
     */
    public ?StatusInfoType $statusInfo = null;

    /**
     * This class does not get 'AdditionalProperties = false' in the schema generation, so it can be extended with arbitrary JSON properties to allow adding custom data.
     */
    public ?object $customData = null;

    /**
     * @param  list<string>|null  $location
     */
    public function __construct(
        PublishFirmwareStatus $status,
        ?array $location = null,
        ?int $requestId = null,
        ?StatusInfoType $statusInfo = null,
        ?object $customData = null,
        ?string $uniqueId = null,
    ) {
        parent::__construct($uniqueId);

        $this->status = $status;
        $this->location = $location;
        $this->requestId = $requestId;
        $this->statusInfo = $statusInfo;
        $this->customData = $customData;
    }
}
