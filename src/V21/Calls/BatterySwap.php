<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V21\Calls;

use VampireEnergy\Ocpp\Attributes\ListOf;
use VampireEnergy\Ocpp\Messages\Call;
use VampireEnergy\Ocpp\V21\Datatypes\BatteryDataType;
use VampireEnergy\Ocpp\V21\Datatypes\IdTokenType;
use VampireEnergy\Ocpp\V21\Enums\BatterySwapEvent;

class BatterySwap extends Call
{
    /**
     * @var list<BatteryDataType>
     */
    #[ListOf(BatteryDataType::class)]
    public array $batteryData;

    /**
     * Battery in/out
     */
    public BatterySwapEvent $eventType;

    /**
     * Contains a case insensitive identifier to use for the authorization and the type of authorization to support multiple forms of identifiers.
     */
    public IdTokenType $idToken;

    /**
     * RequestId to correlate BatteryIn/Out events and optional RequestBatterySwapRequest.
     */
    public int $requestId;

    /**
     * This class does not get 'AdditionalProperties = false' in the schema generation, so it can be extended with arbitrary JSON properties to allow adding custom data.
     */
    public ?object $customData = null;

    /**
     * @param  list<BatteryDataType>  $batteryData
     */
    public function __construct(
        array $batteryData,
        BatterySwapEvent $eventType,
        IdTokenType $idToken,
        int $requestId,
        ?object $customData = null,
        ?string $uniqueId = null,
    ) {
        parent::__construct($uniqueId);

        $this->batteryData = $batteryData;
        $this->eventType = $eventType;
        $this->idToken = $idToken;
        $this->requestId = $requestId;
        $this->customData = $customData;
    }
}
