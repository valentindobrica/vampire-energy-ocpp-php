<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V201\Calls;

use VampireEnergy\Ocpp\Attributes\ListOf;
use VampireEnergy\Ocpp\Messages\Call;
use VampireEnergy\Ocpp\V201\Datatypes\ChargingProfileType;
use VampireEnergy\Ocpp\V201\Enums\ChargingLimitSource;

class ReportChargingProfiles extends Call
{
    /**
     * This class does not get 'AdditionalProperties = false' in the schema generation, so it can be extended with arbitrary JSON properties to allow adding custom data.
     */
    public ?object $customData = null;

    /**
     * Id used to match the <<getchargingprofilesrequest, GetChargingProfilesRequest>> message with the resulting ReportChargingProfilesRequest messages. When the CSMS provided a requestId in the <<getchargingprofilesrequest, GetChargingProfilesRequest>>, this field SHALL contain the same value.
     */
    public int $requestId;

    /**
     * Source that has installed this charging profile.
     */
    public ChargingLimitSource $chargingLimitSource;

    /**
     * @var list<ChargingProfileType>
     */
    #[ListOf(ChargingProfileType::class)]
    public array $chargingProfile;

    /**
     * To Be Continued. Default value when omitted: false. false indicates that there are no further messages as part of this report.
     */
    public ?bool $tbc = null;

    /**
     * The evse to which the charging profile applies. If evseId = 0, the message contains an overall limit for the Charging Station.
     */
    public int $evseId;

    /**
     * @param  list<ChargingProfileType>  $chargingProfile
     */
    public function __construct(
        int $requestId,
        ChargingLimitSource $chargingLimitSource,
        array $chargingProfile,
        int $evseId,
        ?object $customData = null,
        ?bool $tbc = null,
        ?string $uniqueId = null,
    ) {
        parent::__construct($uniqueId);

        $this->customData = $customData;
        $this->requestId = $requestId;
        $this->chargingLimitSource = $chargingLimitSource;
        $this->chargingProfile = $chargingProfile;
        $this->tbc = $tbc;
        $this->evseId = $evseId;
    }
}
