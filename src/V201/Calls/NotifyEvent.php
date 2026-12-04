<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V201\Calls;

use VampireEnergy\Ocpp\Attributes\ListOf;
use VampireEnergy\Ocpp\Messages\Call;
use VampireEnergy\Ocpp\V201\Datatypes\EventDataType;

class NotifyEvent extends Call
{
    /**
     * This class does not get 'AdditionalProperties = false' in the schema generation, so it can be extended with arbitrary JSON properties to allow adding custom data.
     */
    public ?object $customData = null;

    /**
     * Timestamp of the moment this message was generated at the Charging Station.
     */
    public string $generatedAt;

    /**
     * “to be continued” indicator. Indicates whether another part of the report follows in an upcoming notifyEventRequest message. Default value when omitted is false.
     */
    public ?bool $tbc = null;

    /**
     * Sequence number of this message. First message starts at 0.
     */
    public int $seqNo;

    /**
     * @var list<EventDataType>
     */
    #[ListOf(EventDataType::class)]
    public array $eventData;

    /**
     * @param  list<EventDataType>  $eventData
     */
    public function __construct(
        string $generatedAt,
        int $seqNo,
        array $eventData,
        ?object $customData = null,
        ?bool $tbc = null,
        ?string $uniqueId = null,
    ) {
        parent::__construct($uniqueId);

        $this->customData = $customData;
        $this->generatedAt = $generatedAt;
        $this->tbc = $tbc;
        $this->seqNo = $seqNo;
        $this->eventData = $eventData;
    }
}
