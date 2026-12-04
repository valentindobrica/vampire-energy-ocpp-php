<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V21\CallResults;

use VampireEnergy\Ocpp\Attributes\ListOf;
use VampireEnergy\Ocpp\Messages\CallResult;
use VampireEnergy\Ocpp\V21\Datatypes\IdTokenInfoType;
use VampireEnergy\Ocpp\V21\Datatypes\TariffType;
use VampireEnergy\Ocpp\V21\Enums\AuthorizeCertificateStatus;
use VampireEnergy\Ocpp\V21\Enums\EnergyTransferMode;

class Authorize extends CallResult
{
    /**
     * Contains status information about an identifier.
     * It is advised to not stop charging for a token that expires during charging, as ExpiryDate is only used for caching purposes. If ExpiryDate is not given, the status has no end date.
     */
    public IdTokenInfoType $idTokenInfo;

    /**
     * Certificate status information.
     * - if all certificates are valid: return 'Accepted'.
     * - if one of the certificates was revoked, return 'CertificateRevoked'.
     */
    public ?AuthorizeCertificateStatus $certificateStatus = null;

    /**
     * *(2.1)* List of allowed energy transfer modes the EV can choose from. If omitted this defaults to charging only.
     *
     * @var list<EnergyTransferMode>|null
     */
    #[ListOf(EnergyTransferMode::class)]
    public ?array $allowedEnergyTransfer = null;

    /**
     * A tariff is described by fields with prices for:
     * energy,
     * charging time,
     * idle time,
     * fixed fee,
     * reservation time,
     * reservation fixed fee. +
     * Each of these fields may have (optional) conditions that specify when a price is applicable. +
     * The _description_ contains a human-readable explanation of the tariff to be shown to the user. +
     * The other fields are parameters that define the tariff. These are used by the charging station to calculate the price.
     */
    public ?TariffType $tariff = null;

    /**
     * This class does not get 'AdditionalProperties = false' in the schema generation, so it can be extended with arbitrary JSON properties to allow adding custom data.
     */
    public ?object $customData = null;

    /**
     * @param  list<EnergyTransferMode>|null  $allowedEnergyTransfer
     */
    public function __construct(
        string $uniqueId,
        IdTokenInfoType $idTokenInfo,
        ?AuthorizeCertificateStatus $certificateStatus = null,
        ?array $allowedEnergyTransfer = null,
        ?TariffType $tariff = null,
        ?object $customData = null,
    ) {
        parent::__construct($uniqueId);

        $this->idTokenInfo = $idTokenInfo;
        $this->certificateStatus = $certificateStatus;
        $this->allowedEnergyTransfer = $allowedEnergyTransfer;
        $this->tariff = $tariff;
        $this->customData = $customData;
    }
}
