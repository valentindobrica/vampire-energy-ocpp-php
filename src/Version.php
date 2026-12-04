<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp;

/**
 * An OCPP version supported by this package, backed by its OCPP-J WebSocket subprotocol,
 * so the subprotocol negotiated by a connection gives its version:
 * Version::from('ocpp1.6') is Version::V16.
 */
enum Version: string
{
    case V16 = 'ocpp1.6';
    case V201 = 'ocpp2.0.1';
    case V21 = 'ocpp2.1';

    /**
     * Namespace of the generated classes of this version, e.g. VampireEnergy\Ocpp\V16.
     */
    public function namespace(): string
    {
        return __NAMESPACE__.'\\'.$this->name;
    }

    /**
     * Directory of the JSON schemas of this version, e.g. resources/schemas/v16.
     */
    public function schemaDirectory(): string
    {
        return __DIR__.'/../resources/schemas/'.strtolower($this->name);
    }
}
