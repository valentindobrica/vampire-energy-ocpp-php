<?php

declare(strict_types=1);

use VampireEnergy\Ocpp\Version;

/**
 * What is new in OCPP 2.1 compared to 2.0.1, shown with a periodic event stream:
 *
 *   1. A message that only exists in 2.1 (OpenPeriodicEventStream)
 *   2. SEND (messageTypeId 6): a one-way message, never answered
 *   3. CALLRESULTERROR (messageTypeId 5): an error about a received CALLRESULT
 *
 * Everything else works exactly as in the v2.0.1 examples, with version \VampireEnergy\Ocpp\Version::V21
 * and classes from the VampireEnergy\Ocpp\V21 namespace.
 */

require __DIR__.'/../../vendor/autoload.php';

use VampireEnergy\Ocpp\JsonSchemaValidator;
use VampireEnergy\Ocpp\MessageParser;
use VampireEnergy\Ocpp\Messages\CallError;
use VampireEnergy\Ocpp\Messages\MessageTypeId;
use VampireEnergy\Ocpp\Messages\Send;
use VampireEnergy\Ocpp\V21\CallResults\OpenPeriodicEventStream as OpenPeriodicEventStreamResult;
use VampireEnergy\Ocpp\V21\Calls\OpenPeriodicEventStream;
use VampireEnergy\Ocpp\V21\Datatypes\ConstantStreamDataType;
use VampireEnergy\Ocpp\V21\Datatypes\PeriodicEventStreamParamsType;
use VampireEnergy\Ocpp\V21\Enums\GenericStatus;

echo "=== New in OCPP 2.1 ===\n\n";

// --------------------------------------------
// 1. A 2.1-only message: the Charging Station asks to open a stream
//    for a variable monitor (sampled every 10 seconds).
// --------------------------------------------
echo "--- 1. OpenPeriodicEventStream (new in 2.1) ---\n";

$open = new OpenPeriodicEventStream(
    constantStreamData: new ConstantStreamDataType(
        id: 1,
        params: new PeriodicEventStreamParamsType(interval: 10),
        variableMonitoringId: 42,
    ),
);
JsonSchemaValidator::validate($open, Version::V21);
echo 'CS -> CSMS: '.json_encode($open->toArray())."\n";

$accepted = new OpenPeriodicEventStreamResult(uniqueId: $open->uniqueId, status: GenericStatus::Accepted);
JsonSchemaValidator::validate($accepted, Version::V21);
echo 'CSMS -> CS: '.json_encode($accepted->toArray())."\n\n";

// --------------------------------------------
// 2. SEND: the stream data itself. One-way, the CSMS MUST NOT reply.
// --------------------------------------------
echo "--- 2. SEND (messageTypeId 6) ---\n";

$raw = [6, 'stream-1-001', 'NotifyPeriodicEventStream', [
    'id' => 1,                                   // stream id from step 1
    'pending' => 0,                              // values still queued on the station
    'basetime' => '2026-11-17T10:00:00Z',
    'data' => [
        ['t' => 0, 'v' => '230.4'],              // t: seconds after basetime (decimals allowed)
        ['t' => 10.5, 'v' => '229.8'],
    ],
]];

// MessageParser::parse() checks the message against OCPP, then creates its object.
$send = MessageParser::parse($raw, Version::V21);

echo 'Received '.$send::class."\n";
if ($send instanceof Send) {
    echo "It is a SEND: process it, do not answer.\n\n";
}

// --------------------------------------------
// 3. CALLRESULTERROR: the CS could not process the CSMS's CALLRESULT
//    (e.g. the response to step 1). Same codes as a CALLERROR.
// --------------------------------------------
echo "--- 3. CALLRESULTERROR (messageTypeId 5) ---\n";

$rawError = [5, $open->uniqueId, 'FormatViolation', 'Could not process the response', []];

$error = MessageParser::parse($rawError, Version::V21);
if (! $error instanceof CallError) {
    throw new UnexpectedValueException('Expected a CallError');
}

echo 'Received '.$error::class.' ('.$error->errorCode.")\n";
echo 'Is CALLRESULTERROR: '.($error->isCallResultError() ? 'yes' : 'no')."\n";
echo 'Type id: '.MessageTypeId::from($error->toArray()[0])->name."\n";
