<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V21\Datatypes;

use VampireEnergy\Ocpp\Attributes\ListOf;
use VampireEnergy\Ocpp\Datatype;
use VampireEnergy\Ocpp\V21\Enums\MessagePriority;
use VampireEnergy\Ocpp\V21\Enums\MessageState;

class MessageInfoType extends Datatype
{
    /**
     * A physical or logical component
     */
    public ?ComponentType $display = null;

    /**
     * Unique id within an exchange context. It is defined within the OCPP context as a positive Integer value (greater or equal to zero).
     */
    public int $id;

    /**
     * With what priority should this message be shown
     */
    public MessagePriority $priority;

    /**
     * During what state should this message be shown. When omitted this message should be shown in any state of the Charging Station.
     */
    public ?MessageState $state = null;

    /**
     * From what date-time should this message be shown. If omitted: directly.
     */
    public ?string $startDateTime = null;

    /**
     * Until what date-time should this message be shown, after this date/time this message SHALL be removed.
     */
    public ?string $endDateTime = null;

    /**
     * During which transaction shall this message be shown.
     * Message SHALL be removed by the Charging Station after transaction has
     * ended.
     */
    public ?string $transactionId = null;

    /**
     * Contains message details, for a message to be displayed on a Charging Station.
     */
    public MessageContentType $message;

    /**
     * @var list<MessageContentType>|null
     */
    #[ListOf(MessageContentType::class)]
    public ?array $messageExtra = null;

    /**
     * This class does not get 'AdditionalProperties = false' in the schema generation, so it can be extended with arbitrary JSON properties to allow adding custom data.
     */
    public ?object $customData = null;

    /**
     * @param  list<MessageContentType>|null  $messageExtra
     */
    public function __construct(
        int $id,
        MessagePriority $priority,
        MessageContentType $message,
        ?ComponentType $display = null,
        ?MessageState $state = null,
        ?string $startDateTime = null,
        ?string $endDateTime = null,
        ?string $transactionId = null,
        ?array $messageExtra = null,
        ?object $customData = null,
    ) {
        $this->display = $display;
        $this->id = $id;
        $this->priority = $priority;
        $this->state = $state;
        $this->startDateTime = $startDateTime;
        $this->endDateTime = $endDateTime;
        $this->transactionId = $transactionId;
        $this->message = $message;
        $this->messageExtra = $messageExtra;
        $this->customData = $customData;
    }
}
