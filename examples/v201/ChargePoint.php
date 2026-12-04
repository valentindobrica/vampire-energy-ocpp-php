<?php

declare(strict_types=1);

/**
 * OCPP 2.0.1 Charging Station (WebSocket client): connects to the example CSMS,
 * sends a few Calls, prints the answers and exits.
 *
 *   php examples/v201/CentralSystem.php &
 *   php examples/v201/ChargePoint.php [--uri=ws://127.0.0.1:8080]
 *
 * Needs phrity/websocket (composer require phrity/websocket).
 */
use VampireEnergy\Ocpp\JsonSchemaValidator;
use VampireEnergy\Ocpp\Messages\Call;
use VampireEnergy\Ocpp\V201\Calls\BootNotification;
use VampireEnergy\Ocpp\V201\Calls\ClearCache;
use VampireEnergy\Ocpp\V201\Calls\Heartbeat;
use VampireEnergy\Ocpp\V201\Calls\StatusNotification;
use VampireEnergy\Ocpp\V201\Datatypes\ChargingStationType;
use VampireEnergy\Ocpp\V201\Enums\BootReason;
use VampireEnergy\Ocpp\V201\Enums\ConnectorStatus;
use VampireEnergy\Ocpp\Version;
use WebSocket\Client;
use WebSocket\Connection;
use WebSocket\Exception\ExceptionInterface;
use WebSocket\Message\Text;
use WebSocket\Middleware\CloseHandler;
use WebSocket\Middleware\PingResponder;

require __DIR__.'/../../vendor/autoload.php';

const OCPP_VERSION = Version::V201;

if (! class_exists(Client::class)) {
    throw new Exception('phrity/websocket is required for examples. Run: composer require phrity/websocket');
}

/** @var list<Call> $calls */
$calls = [
    new BootNotification(
        chargingStation: new ChargingStationType(model: 'MyModel', vendorName: 'MyVendor'),
        reason: BootReason::PowerUp,
    ),
    new Heartbeat(),
    new StatusNotification(
        timestamp: gmdate('Y-m-d\\TH:i:s\\Z'),
        connectorStatus: ConnectorStatus::Available,
        evseId: 1,
        connectorId: 1,
    ),
    // Not handled by the example CSMS: it answers with a CALLERROR (NotSupported).
    new ClearCache(),
];
$pending = count($calls);

$options = getopt('', ['uri:']);
$uri = is_string($options['uri'] ?? null) ? $options['uri'] : 'ws://127.0.0.1:8080';

$client = new Client($uri);
$client
    ->addMiddleware(new CloseHandler())
    ->addMiddleware(new PingResponder());

$client
    ->onHandshake(function (Client $client) use ($calls): void {
        echo "Charging Station: connected\n";

        foreach ($calls as $call) {
            JsonSchemaValidator::validate($call, OCPP_VERSION);
            $json = (string) json_encode($call->toArray());

            echo "Charging Station -> CSMS: {$json}\n";
            $client->text($json);
        }
    })
    ->onText(function (Client $client, Connection $connection, Text $message) use (&$pending): void {
        echo "CSMS -> Charging Station: {$message->getContent()}\n";

        if (--$pending === 0) {
            $client->close();
            $client->stop();
        }
    })
    ->onError(function (Client $client, ?Connection $connection, ExceptionInterface $exception): void {
        echo "Charging Station: error: {$exception->getMessage()}\n";
        $client->stop();
    })
    ->start();
