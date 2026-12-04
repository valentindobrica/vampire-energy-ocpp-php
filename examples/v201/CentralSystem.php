<?php

declare(strict_types=1);

/**
 * OCPP 2.0.1 CSMS (WebSocket server) that answers the Calls of the example Charging Station.
 *
 *   php examples/v201/CentralSystem.php [--port=8080]
 *
 * Needs phrity/websocket (composer require phrity/websocket).
 */
use VampireEnergy\Ocpp\Exceptions\NotSupportedError;
use VampireEnergy\Ocpp\InvalidMessageException;
use VampireEnergy\Ocpp\JsonSchemaValidator;
use VampireEnergy\Ocpp\MessageParser;
use VampireEnergy\Ocpp\Messages\Call;
use VampireEnergy\Ocpp\Messages\CallError;
use VampireEnergy\Ocpp\Messages\CallResult;
use VampireEnergy\Ocpp\Messages\MessageTypeId;
use VampireEnergy\Ocpp\V201\CallResults\BootNotification as BootNotificationResult;
use VampireEnergy\Ocpp\V201\CallResults\Heartbeat as HeartbeatResult;
use VampireEnergy\Ocpp\V201\CallResults\StatusNotification as StatusNotificationResult;
use VampireEnergy\Ocpp\V201\Calls\BootNotification;
use VampireEnergy\Ocpp\V201\Calls\Heartbeat;
use VampireEnergy\Ocpp\V201\Calls\StatusNotification;
use VampireEnergy\Ocpp\V201\Enums\RegistrationStatus;
use VampireEnergy\Ocpp\Version;
use WebSocket\Connection;
use WebSocket\Exception\ExceptionInterface;
use WebSocket\Message\Text;
use WebSocket\Middleware\CloseHandler;
use WebSocket\Middleware\PingResponder;
use WebSocket\Server;

require __DIR__.'/../../vendor/autoload.php';

const OCPP_VERSION = Version::V201;

if (! class_exists(Server::class)) {
    throw new Exception('phrity/websocket is required for examples. Run: composer require phrity/websocket');
}

/**
 * The response to a Call: a CallResult for the actions this example handles, a CALLERROR otherwise.
 */
function respond(Call $call): CallResult|CallError
{
    $uniqueId = $call->getUniqueId();

    return match (true) {
        $call instanceof BootNotification => new BootNotificationResult(
            uniqueId: $uniqueId,
            currentTime: gmdate('Y-m-d\\TH:i:s\\Z'),
            interval: 60,
            status: RegistrationStatus::Accepted,
        ),
        $call instanceof Heartbeat => new HeartbeatResult(uniqueId: $uniqueId, currentTime: gmdate('Y-m-d\\TH:i:s\\Z')),
        $call instanceof StatusNotification => new StatusNotificationResult($uniqueId),
        default => new NotSupportedError($uniqueId), // an OCPP action this example does not handle
    };
}

/**
 * Parse a message received from the Charging Station and build the JSON of the answer,
 * or null for messages that are not answered (CallResults and CallErrors).
 */
function answer(string $data): ?string
{
    $message = json_decode($data, true);
    $message = is_array($message) ? $message : [];

    // This CSMS sends no Calls, so it receives no CallResults to match to them.
    if (($message[0] ?? null) === MessageTypeId::CallResult->value) {
        return null;
    }

    try {
        $call = MessageParser::parse($message, OCPP_VERSION);
    } catch (InvalidMessageException $invalidMessageException) {
        // The message breaks OCPP, e.g. an unknown action or a missing field: answer with its CALLERROR.
        return (string) json_encode($invalidMessageException->error->toArray());
    }

    if (! $call instanceof Call) {
        return null;
    }

    $response = respond($call);
    JsonSchemaValidator::validate($response, OCPP_VERSION);

    return (string) json_encode($response->toArray());
}

$options = getopt('', ['port:']);
$port = is_string($options['port'] ?? null) ? (int) $options['port'] : 8080;

$server = new Server($port);
$server
    ->addMiddleware(new CloseHandler())
    ->addMiddleware(new PingResponder());

echo "CSMS: listening on port {$server->getPort()}\n";

$server
    ->onHandshake(function (Server $server, Connection $connection): void {
        echo "CSMS: {$connection->getRemoteName()} connected\n";
    })
    ->onDisconnect(function (Server $server, Connection $connection): void {
        echo "CSMS: {$connection->getRemoteName()} disconnected\n";
    })
    ->onText(function (Server $server, Connection $connection, Text $message): void {
        echo "Charging Station -> CSMS: {$message->getContent()}\n";

        $response = answer($message->getContent());
        if ($response !== null) {
            echo "CSMS -> Charging Station: {$response}\n";
            $connection->text($response);
        }
    })
    ->onError(function (Server $server, ?Connection $connection, ExceptionInterface $exception): void {
        echo "CSMS: error: {$exception->getMessage()}\n";
    })
    ->start();
