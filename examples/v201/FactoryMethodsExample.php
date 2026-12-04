<?php

declare(strict_types=1);

use VampireEnergy\Ocpp\V201\CallResults\BootNotification;
use VampireEnergy\Ocpp\Version;

/**
 * Example demonstrating the factory methods for creating Call and CallResult objects
 * from raw OCPP 2.0.1 message arrays.
 *
 * This eliminates boilerplate code when parsing incoming OCPP messages.
 */

require __DIR__.'/../../vendor/autoload.php';

use VampireEnergy\Ocpp\InvalidMessageException;
use VampireEnergy\Ocpp\JsonSchemaValidator;
use VampireEnergy\Ocpp\MessageParser;
use VampireEnergy\Ocpp\Messages\Call;
use VampireEnergy\Ocpp\Messages\CallResult;

echo "=== OCPP v2.0.1 Factory Methods Example ===\n\n";

// ============================================
// Example 1: Create a Call from raw message array
// ============================================
echo "--- Example 1: Creating BootNotification Call from raw array ---\n";

// This is how a raw OCPP 2.0.1 BootNotification looks
$rawBootNotification = [
    2,                          // messageTypeID (2 = Call)
    'boot-001',                 // UniqueId
    'BootNotification',         // action
    [                           // payload (OCPP 2.0.1 format)
        'chargingStation' => [
            'model' => 'ModelX',
            'vendorName' => 'VendorY',
        ],
        'reason' => 'PowerUp',
    ],
];

// Using Call::fromArray() static method
$bootCall = Call::fromArray($rawBootNotification, Version::V201);

echo "Created BootNotification Call:\n";
echo "  - Unique ID: {$bootCall->uniqueId}\n";
echo '  - Type: '.$bootCall::class."\n";

// Validate the object
try {
    JsonSchemaValidator::validate($bootCall, Version::V201);
    echo "  - Validation: PASSED\n\n";
} catch (InvalidMessageException $invalidMessageException) {
    echo "  - Validation: {$invalidMessageException->getMessage()}\n\n";
}

// ============================================
// Example 2: Parse any received message with MessageParser
// ============================================
echo "--- Example 2: Parsing a Heartbeat with MessageParser ---\n";

$rawHeartbeat = [
    2,
    'hb-001',
    'Heartbeat',
    [],
];

// MessageParser::parse() checks the message against OCPP, then creates its object.
$heartbeatCall = MessageParser::parse($rawHeartbeat, Version::V201);
echo "Parsed Heartbeat Call\n";
echo "  - Unique ID: {$heartbeatCall->uniqueId}\n";
echo '  - Type: '.$heartbeatCall::class."\n\n";

// ============================================
// Example 3: Create a CallResult from raw message array
// ============================================
echo "--- Example 3: Creating BootNotification CallResult from raw array ---\n";

$rawBootResponse = [
    3,                          // messageTypeID (3 = CallResult)
    'boot-001',                 // UniqueId
    [                           // payload (OCPP 2.0.1 format)
        'status' => 'Accepted',
        'currentTime' => date('c'),
        'interval' => 300,
    ],
];

// For CallResult, we need to specify which action this is a response to
/** @var BootNotification $bootResult */
$bootResult = CallResult::fromArray($rawBootResponse, 'BootNotification', Version::V201);

echo "Created BootNotification CallResult:\n";
echo "  - Status: {$bootResult->status->value}\n";
echo "  - Interval: {$bootResult->interval}\n";
echo "  - Unique ID: {$bootResult->uniqueId}\n\n";

// ============================================
// Example 4: StatusNotification (v2.0.1 format)
// ============================================
echo "--- Example 4: StatusNotification in v2.0.1 format ---\n";

$rawStatusNotification = [
    2,
    'status-001',
    'StatusNotification',
    [
        'timestamp' => date('c'),
        'connectorStatus' => 'Available',
        'evseId' => 1,
        'connectorId' => 1,
    ],
];

$statusCall = Call::fromArray($rawStatusNotification, Version::V201);
echo "Created StatusNotification Call:\n";
echo '  - Type: '.$statusCall::class."\n";
echo "  - Unique ID: {$statusCall->uniqueId}\n\n";

// ============================================
// Example 5: Handling unknown message types
// ============================================
echo "--- Example 5: Error handling for unknown actions ---\n";

try {
    $unknownMessage = [2, 'msg-999', 'UnknownAction', []];
    Call::fromArray($unknownMessage, Version::V201);
} catch (InvalidMessageException $invalidMessageException) {
    // The CALLERROR to answer with: NotImplemented, with the UniqueId of the message.
    echo "Caught expected error: {$invalidMessageException->getMessage()}\n";
    echo '  - Answer: '.json_encode($invalidMessageException->error->toArray())."\n\n";
}

// ============================================
// Example 6: Full workflow simulation
// ============================================
echo "--- Example 6: Full workflow simulation ---\n";

// Step 1: Receive raw JSON from WebSocket
$incomingJson = '[2, "trans-001", "TransactionEvent", {"eventType": "Started", "timestamp": "2026-01-30T12:00:00Z", "triggerReason": "Authorized", "seqNo": 0, "transactionInfo": {"transactionId": "tx-123"}}]';
echo "1. Received: {$incomingJson}\n";

// Step 2: Parse JSON
$rawMessage = json_decode($incomingJson, true);

// Step 3: Create typed object
$transactionCall = Call::fromArray($rawMessage, Version::V201);
echo '2. Parsed into: '.$transactionCall::class."\n";

// Step 4: Access typed properties (if they exist on the class)
echo "3. Unique ID: {$transactionCall->uniqueId}\n";

// Step 5: Convert back for response
$responseArray = $transactionCall->toArray();
echo '4. Serialized: '.json_encode($responseArray)."\n\n";

echo "=== Example Complete ===\n";
