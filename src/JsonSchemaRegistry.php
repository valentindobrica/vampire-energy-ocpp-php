<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp;

use InvalidArgumentException;
use ReflectionClass;
use VampireEnergy\Ocpp\Messages\Call;
use VampireEnergy\Ocpp\Messages\CallResult;
use VampireEnergy\Ocpp\Messages\Send;

/**
 * Finds the JSON schema of a message in resources/schemas.
 */
class JsonSchemaRegistry
{
    /**
     * The schema of a message object.
     *
     * @return array<mixed>
     *
     * @throws InvalidArgumentException $version has no schema for the message, e.g. an OCPP 2.1
     *                                  message checked as OCPP 1.6.
     */
    public function getSchema(Call|CallResult $message, Version $version): array
    {
        [$action, $type] = $message instanceof Call
            ? [$message->getAction(), $message instanceof Send ? 'Sends' : 'Calls']
            : [new ReflectionClass($message)->getShortName(), 'CallResults'];

        return $this->findSchema($action, $type, $version)
            ?? throw new InvalidArgumentException("{$version->value} has no schema for the {$type} {$action}");
    }

    /**
     * Find the schema of an action, e.g. ('BootNotification', 'Calls', Version::V21) loads
     * BootNotificationRequest.json: Calls get the "Request" suffix (except in OCPP 1.6)
     * and CallResults the "Response" suffix; Sends have none.
     *
     * @param  'Calls'|'CallResults'|'Sends'  $type
     * @return array<mixed>|null The decoded schema, or null if the version has none.
     */
    public function findSchema(string $action, string $type, Version $version): ?array
    {
        // OCPP 1.6 has no SEND messages; its Call schemas have no suffix either.
        if ($type === 'Sends' && $version === Version::V16) {
            return null;
        }

        $suffix = match (true) {
            $type === 'CallResults' => 'Response',
            $type === 'Calls' && $version !== Version::V16 => 'Request',
            default => '',
        };

        // The action names a file: only letters and digits, like the OCPP action names.
        $filePath = $version->schemaDirectory()."/{$action}{$suffix}.json";
        if (preg_match('/^[A-Za-z0-9]+$/', $action) !== 1 || ! is_file($filePath)) {
            return null;
        }

        return (array) json_decode((string) file_get_contents($filePath), true, 512, JSON_THROW_ON_ERROR);
    }
}
