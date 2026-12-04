<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V16\Calls;

use VampireEnergy\Ocpp\Attributes\ListOf;
use VampireEnergy\Ocpp\Messages\Call;
use VampireEnergy\Ocpp\V16\Datatypes\AuthorizationData;
use VampireEnergy\Ocpp\V16\Enums\UpdateType;

class SendLocalList extends Call
{
    public int $listVersion;

    /**
     * @var list<AuthorizationData>|null
     */
    #[ListOf(AuthorizationData::class)]
    public ?array $localAuthorizationList = null;

    public UpdateType $updateType;

    /**
     * @param  list<AuthorizationData>|null  $localAuthorizationList
     */
    public function __construct(
        int $listVersion,
        UpdateType $updateType,
        ?array $localAuthorizationList = null,
        ?string $uniqueId = null,
    ) {
        parent::__construct($uniqueId);

        $this->listVersion = $listVersion;
        $this->localAuthorizationList = $localAuthorizationList;
        $this->updateType = $updateType;
    }
}
