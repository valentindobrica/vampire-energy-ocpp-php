<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V21\Calls;

use VampireEnergy\Ocpp\Messages\Call;
use VampireEnergy\Ocpp\V21\Enums\DERControl;
use VampireEnergy\Ocpp\V21\Enums\GridEventFault;

class NotifyDERAlarm extends Call
{
    /**
     * Name of DER control, e.g. LFMustTrip
     */
    public DERControl $controlType;

    /**
     * Type of grid event that caused this
     */
    public ?GridEventFault $gridEventFault = null;

    /**
     * True when error condition has ended.
     * Absent or false when alarm has started.
     */
    public ?bool $alarmEnded = null;

    /**
     * Time of start or end of alarm.
     */
    public string $timestamp;

    /**
     * Optional info provided by EV.
     */
    public ?string $extraInfo = null;

    /**
     * This class does not get 'AdditionalProperties = false' in the schema generation, so it can be extended with arbitrary JSON properties to allow adding custom data.
     */
    public ?object $customData = null;

    public function __construct(
        DERControl $controlType,
        string $timestamp,
        ?GridEventFault $gridEventFault = null,
        ?bool $alarmEnded = null,
        ?string $extraInfo = null,
        ?object $customData = null,
        ?string $uniqueId = null,
    ) {
        parent::__construct($uniqueId);

        $this->controlType = $controlType;
        $this->gridEventFault = $gridEventFault;
        $this->alarmEnded = $alarmEnded;
        $this->timestamp = $timestamp;
        $this->extraInfo = $extraInfo;
        $this->customData = $customData;
    }
}
