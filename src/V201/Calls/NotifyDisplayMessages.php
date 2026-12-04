<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V201\Calls;

use VampireEnergy\Ocpp\Attributes\ListOf;
use VampireEnergy\Ocpp\Messages\Call;
use VampireEnergy\Ocpp\V201\Datatypes\MessageInfoType;

class NotifyDisplayMessages extends Call
{
    /**
     * This class does not get 'AdditionalProperties = false' in the schema generation, so it can be extended with arbitrary JSON properties to allow adding custom data.
     */
    public ?object $customData = null;

    /**
     * @var list<MessageInfoType>|null
     */
    #[ListOf(MessageInfoType::class)]
    public ?array $messageInfo = null;

    /**
     * The id of the <<getdisplaymessagesrequest,GetDisplayMessagesRequest>> that requested this message.
     */
    public int $requestId;

    /**
     * "to be continued" indicator. Indicates whether another part of the report follows in an upcoming NotifyDisplayMessagesRequest message. Default value when omitted is false.
     */
    public ?bool $tbc = null;

    /**
     * @param  list<MessageInfoType>|null  $messageInfo
     */
    public function __construct(
        int $requestId,
        ?object $customData = null,
        ?array $messageInfo = null,
        ?bool $tbc = null,
        ?string $uniqueId = null,
    ) {
        parent::__construct($uniqueId);

        $this->customData = $customData;
        $this->messageInfo = $messageInfo;
        $this->requestId = $requestId;
        $this->tbc = $tbc;
    }
}
