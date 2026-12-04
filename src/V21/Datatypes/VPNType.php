<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V21\Datatypes;

use VampireEnergy\Ocpp\Datatype;
use VampireEnergy\Ocpp\V21\Enums\VPN;

class VPNType extends Datatype
{
    /**
     * VPN Server Address
     */
    public string $server;

    /**
     * VPN User
     */
    public string $user;

    /**
     * VPN group.
     */
    public ?string $group = null;

    /**
     * *(2.1)* VPN Password.
     */
    public string $password;

    /**
     * VPN shared secret.
     */
    public string $key;

    /**
     * Type of VPN
     */
    public VPN $type;

    /**
     * This class does not get 'AdditionalProperties = false' in the schema generation, so it can be extended with arbitrary JSON properties to allow adding custom data.
     */
    public ?object $customData = null;

    public function __construct(
        string $server,
        string $user,
        string $password,
        string $key,
        VPN $type,
        ?string $group = null,
        ?object $customData = null,
    ) {
        $this->server = $server;
        $this->user = $user;
        $this->group = $group;
        $this->password = $password;
        $this->key = $key;
        $this->type = $type;
        $this->customData = $customData;
    }
}
