<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V201\Calls;

use VampireEnergy\Ocpp\Attributes\ListOf;
use VampireEnergy\Ocpp\Messages\Call;
use VampireEnergy\Ocpp\V201\Datatypes\AuthorizationData;
use VampireEnergy\Ocpp\V201\Enums\Update;

class SendLocalList extends Call
{
    /**
     * This class does not get 'AdditionalProperties = false' in the schema generation, so it can be extended with arbitrary JSON properties to allow adding custom data.
     */
    public ?object $customData = null;

    /**
     * @var list<AuthorizationData>|null
     */
    #[ListOf(AuthorizationData::class)]
    public ?array $localAuthorizationList = null;

    /**
     * In case of a full update this is the version number of the full list. In case of a differential update it is the version number of the list after the update has been applied.
     */
    public int $versionNumber;

    /**
     * This contains the type of update (full or differential) of this request.
     */
    public Update $updateType;

    /**
     * @param  list<AuthorizationData>|null  $localAuthorizationList
     */
    public function __construct(
        int $versionNumber,
        Update $updateType,
        ?object $customData = null,
        ?array $localAuthorizationList = null,
        ?string $uniqueId = null,
    ) {
        parent::__construct($uniqueId);

        $this->customData = $customData;
        $this->localAuthorizationList = $localAuthorizationList;
        $this->versionNumber = $versionNumber;
        $this->updateType = $updateType;
    }
}
