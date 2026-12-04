<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V21\CallResults;

use VampireEnergy\Ocpp\Messages\CallResult;
use VampireEnergy\Ocpp\V21\Datatypes\StatusInfoType;
use VampireEnergy\Ocpp\V21\Enums\RegistrationStatus;

class BootNotification extends CallResult
{
    /**
     * This contains the CSMS’s current time.
     */
    public string $currentTime;

    /**
     * When <<cmn_registrationstatusenumtype,Status>> is Accepted, this contains the heartbeat interval in seconds. If the CSMS returns something other than Accepted, the value of the interval field indicates the minimum wait time before sending a next BootNotification request.
     */
    public int $interval;

    /**
     * This contains whether the Charging Station has been registered
     * within the CSMS.
     */
    public RegistrationStatus $status;

    /**
     * Element providing more information about the status.
     */
    public ?StatusInfoType $statusInfo = null;

    /**
     * This class does not get 'AdditionalProperties = false' in the schema generation, so it can be extended with arbitrary JSON properties to allow adding custom data.
     */
    public ?object $customData = null;

    public function __construct(
        string $uniqueId,
        string $currentTime,
        int $interval,
        RegistrationStatus $status,
        ?StatusInfoType $statusInfo = null,
        ?object $customData = null,
    ) {
        parent::__construct($uniqueId);

        $this->currentTime = $currentTime;
        $this->interval = $interval;
        $this->status = $status;
        $this->statusInfo = $statusInfo;
        $this->customData = $customData;
    }
}
