<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V21\Calls;

use VampireEnergy\Ocpp\Messages\Call;
use VampireEnergy\Ocpp\V21\Enums\MessagePriority;
use VampireEnergy\Ocpp\V21\Enums\MessageState;

class GetDisplayMessages extends Call
{
    /**
     * If provided the Charging Station shall return Display Messages of the given ids. This field SHALL NOT contain more ids than set in <<configkey-number-of-display-messages,NumberOfDisplayMessages.maxLimit>>
     *
     * @var list<int>|null
     */
    public ?array $id = null;

    /**
     * The Id of this request.
     */
    public int $requestId;

    /**
     * If provided the Charging Station shall return Display Messages with the given priority only.
     */
    public ?MessagePriority $priority = null;

    /**
     * If provided the Charging Station shall return Display Messages with the given state only.
     */
    public ?MessageState $state = null;

    /**
     * This class does not get 'AdditionalProperties = false' in the schema generation, so it can be extended with arbitrary JSON properties to allow adding custom data.
     */
    public ?object $customData = null;

    /**
     * @param  list<int>|null  $id
     */
    public function __construct(
        int $requestId,
        ?array $id = null,
        ?MessagePriority $priority = null,
        ?MessageState $state = null,
        ?object $customData = null,
        ?string $uniqueId = null,
    ) {
        parent::__construct($uniqueId);

        $this->id = $id;
        $this->requestId = $requestId;
        $this->priority = $priority;
        $this->state = $state;
        $this->customData = $customData;
    }
}
