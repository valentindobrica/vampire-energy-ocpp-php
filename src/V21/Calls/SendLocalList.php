<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V21\Calls;

use VampireEnergy\Ocpp\Attributes\ListOf;
use VampireEnergy\Ocpp\Messages\Call;
use VampireEnergy\Ocpp\V21\Datatypes\AuthorizationData;
use VampireEnergy\Ocpp\V21\Enums\Update;

class SendLocalList extends Call
{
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
     * This class does not get 'AdditionalProperties = false' in the schema generation, so it can be extended with arbitrary JSON properties to allow adding custom data.
     */
    public ?object $customData = null;

    /**
     * @param  list<AuthorizationData>|null  $localAuthorizationList
     */
    public function __construct(
        int $versionNumber,
        Update $updateType,
        ?array $localAuthorizationList = null,
        ?object $customData = null,
        ?string $uniqueId = null,
    ) {
        parent::__construct($uniqueId);

        $this->localAuthorizationList = $localAuthorizationList;
        $this->versionNumber = $versionNumber;
        $this->updateType = $updateType;
        $this->customData = $customData;
    }
}
