<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V21\Calls;

use VampireEnergy\Ocpp\Attributes\ListOf;
use VampireEnergy\Ocpp\Messages\Call;
use VampireEnergy\Ocpp\V21\Enums\EnergyTransferMode;

class NotifyAllowedEnergyTransfer extends Call
{
    /**
     * The transaction for which the allowed energy transfer is allowed.
     */
    public string $transactionId;

    /**
     * Modes of energy transfer that are accepted by CSMS.
     *
     * @var list<EnergyTransferMode>
     */
    #[ListOf(EnergyTransferMode::class)]
    public array $allowedEnergyTransfer;

    /**
     * This class does not get 'AdditionalProperties = false' in the schema generation, so it can be extended with arbitrary JSON properties to allow adding custom data.
     */
    public ?object $customData = null;

    /**
     * @param  list<EnergyTransferMode>  $allowedEnergyTransfer
     */
    public function __construct(
        string $transactionId,
        array $allowedEnergyTransfer,
        ?object $customData = null,
        ?string $uniqueId = null,
    ) {
        parent::__construct($uniqueId);

        $this->transactionId = $transactionId;
        $this->allowedEnergyTransfer = $allowedEnergyTransfer;
        $this->customData = $customData;
    }
}
