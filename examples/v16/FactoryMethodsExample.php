<?php

declare(strict_types=1);

use VampireEnergy\Ocpp\V16\CallResults\Heartbeat;
use VampireEnergy\Ocpp\V16\Calls\BootNotification;
use VampireEnergy\Ocpp\Version;

/**
 * Example demonstrating the factory methods for creating Call and CallResult objects
 * from raw OCPP message arrays.
 *
 * This eliminates boilerplate code when parsing incoming OCPP messages.
 */

require __DIR__.'/../../vendor/autoload.php';

use VampireEnergy\Ocpp\InvalidMessageException;
use VampireEnergy\Ocpp\JsonSchemaValidator;
use VampireEnergy\Ocpp\MessageParser;
use VampireEnergy\Ocpp\Messages\Call;
use VampireEnergy\Ocpp\Messages\CallResult;

echo "=== OCPP v1.6 Factory Methods Example ===\n\n";

// ============================================
// Example 1: Create a Call from raw message array
// ============================================
echo "--- Example 1: Creating Call from raw array ---\n";

// This is how a raw OCPP Call message looks when received via WebSocket
$rawBootNotification = [
    2,                          // messageTypeID (2 = Call)
    '19223201',                 // UniqueId
    'BootNotification',         // action
    [                           // payload
        'chargePointVendor' => 'VendorX',
        'chargePointModel' => 'ModelY',
        'chargePointSerialNumber' => 'SN123456',
        'firmwareVersion' => '1.0.0',
    ],
];

// Using Call::fromArray() static method
/** @var BootNotification $bootCall */
$bootCall = Call::fromArray($rawBootNotification, Version::V16);

echo "Created BootNotification Call:\n";
echo "  - Vendor: {$bootCall->chargePointVendor}\n";
echo "  - Model: {$bootCall->chargePointModel}\n";
echo "  - Serial: {$bootCall->chargePointSerialNumber}\n";
echo "  - Unique ID: {$bootCall->uniqueId}\n";

// Validate the object
JsonSchemaValidator::validate($bootCall, Version::V16);
echo "  - Validation: PASSED\n\n";

// ============================================
// Example 2: Parse any received message with MessageParser
// ============================================
echo "--- Example 2: Parsing messages with MessageParser ---\n";

$rawHeartbeat = [
    2,
    '19223202',
    'Heartbeat',
    [],
];

// MessageParser::parse() checks the message against OCPP, then creates its object.
$heartbeatCall = MessageParser::parse($rawHeartbeat, Version::V16);
echo "Parsed Heartbeat Call\n";
echo "  - Unique ID: {$heartbeatCall->uniqueId}\n";
echo '  - Type: '.$heartbeatCall::class."\n";

// A message that breaks OCPP is rejected with the CALLERROR to answer it with.
try {
    MessageParser::parse([2, '19223203', 'BootNotification', ['chargePointVendor' => 'VendorX']], Version::V16);
} catch (InvalidMessageException $invalidMessageException) {
    echo '  - Rejected BootNotification without chargePointModel: '.json_encode($invalidMessageException->error->toArray())."\n\n";
}

// ============================================
// Example 3: Create a Call with named arguments
// ============================================
echo "--- Example 3: Creating a Call with named arguments ---\n";

use VampireEnergy\Ocpp\V16\Calls\StatusNotification;
use VampireEnergy\Ocpp\V16\Enums\ChargePointErrorCode;
use VampireEnergy\Ocpp\V16\Enums\ChargePointStatus;

// Required arguments are checked by PHP (and PHPStan); optional ones default to null.
$statusCall = new StatusNotification(
    connectorId: 1,
    errorCode: ChargePointErrorCode::NoError,
    status: ChargePointStatus::Available,
    timestamp: gmdate('Y-m-d\\TH:i:s\\Z'),
);

echo "Created StatusNotification with named arguments:\n";
echo "  - Connector ID: {$statusCall->connectorId}\n";
// Enum-typed properties always hold the enum case, also when the message was received.
echo "  - Status: {$statusCall->status->value}\n";
echo "  - Error Code: {$statusCall->errorCode->value}\n";

// ============================================
// Example 4: Create a CallResult from raw message array
// ============================================
echo "--- Example 4: Creating CallResult from raw array ---\n";

// This is how a raw OCPP CallResult message looks when received
$rawBootResponse = [
    3,                          // messageTypeID (3 = CallResult)
    '19223201',                 // UniqueId (matches the original Call)
    [                           // payload
        'status' => 'Accepted',
        'currentTime' => date('c'),
        'interval' => 300,
    ],
];

// For CallResult, we need to specify which action this is a response to
/** @var VampireEnergy\Ocpp\V16\CallResults\BootNotification $bootResult */
$bootResult = CallResult::fromArray($rawBootResponse, 'BootNotification', Version::V16);

echo "Created BootNotification CallResult:\n";
echo "  - Status: {$bootResult->status->value}\n";
echo "  - Interval: {$bootResult->interval}\n";
echo "  - Unique ID: {$bootResult->uniqueId}\n";

// Validate the object
JsonSchemaValidator::validate($bootResult, Version::V16);
echo "  - Validation: PASSED\n\n";

// ============================================
// Example 5: Parse a CallResult with MessageParser
// ============================================
echo "--- Example 5: Parsing a CallResult with MessageParser ---\n";

$rawHeartbeatResponse = [
    3,
    '19223202',
    [
        'currentTime' => date('c'),
    ],
];

// A CallResult does not name its action: pass the action of the Call it answers
/** @var Heartbeat $heartbeatResult */
$heartbeatResult = MessageParser::parse($rawHeartbeatResponse, Version::V16, 'Heartbeat');
echo "Parsed Heartbeat CallResult\n";
echo "  - Current Time: {$heartbeatResult->currentTime}\n";
echo '  - Type: '.$heartbeatResult::class."\n\n";

// ============================================
// Example 6: Full round-trip simulation
// ============================================
echo "--- Example 6: Full round-trip simulation ---\n";

// Simulate receiving a raw message (as if from WebSocket)
$incomingJson = '[2, "msg-001", "MeterValues", {"connectorId": 1, "meterValue": []}]';
$incomingMessage = json_decode($incomingJson, true);

echo "Received raw JSON: {$incomingJson}\n";

// Parse into typed object
$meterValuesCall = Call::fromArray($incomingMessage, Version::V16);
echo 'Parsed into: '.$meterValuesCall::class."\n";

// Convert back to array for sending
$outgoingArray = $meterValuesCall->toArray();
$outgoingJson = json_encode($outgoingArray);
echo "Converted back to JSON: {$outgoingJson}\n\n";

echo "=== Example Complete ===\n";
