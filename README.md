# OCPP for PHP

[![Packagist](https://img.shields.io/packagist/v/vampire-energy/ocpp-php)](https://packagist.org/packages/vampire-energy/ocpp-php)
[![Downloads](https://img.shields.io/packagist/dt/vampire-energy/ocpp-php)](https://packagist.org/packages/vampire-energy/ocpp-php)
[![Tests](https://github.com/valentindobrica/vampire-energy-ocpp-php/actions/workflows/tests.yml/badge.svg)](https://github.com/valentindobrica/vampire-energy-ocpp-php/actions/workflows/tests.yml)

Typed PHP classes for every message of the Open Charge Point Protocol (OCPP-J), generated from the official JSON schemas of **OCPP 1.6**, **OCPP 2.0.1** and **OCPP 2.1**, with JSON schema validation.

Use it to build a **CSMS / Central System** or a **Charging Station / Charge Point**: it checks the messages you receive against OCPP and parses them into typed objects, answers invalid ones with the right CALLERROR, lets you build the messages you send with named arguments, and validates them against the OCPP schemas. It does not open WebSocket connections or keep state; pair it with the WebSocket server or client of your choice.

```php
use VampireEnergy\Ocpp\V16\CallResults\BootNotification;
use VampireEnergy\Ocpp\V16\Enums\RegistrationStatus;

return new BootNotification(
    uniqueId: $call->getUniqueId(),
    status: RegistrationStatus::Accepted,
    currentTime: gmdate('Y-m-d\TH:i:s\Z'),
    interval: 300,
);
```

## Contents

- [Requirements and installation](#requirements-and-installation)
- [Supported versions](#supported-versions)
- [Quick start: answering a Charge Point](#quick-start-answering-a-charge-point)
- [Messages and classes](#messages-and-classes)
- [Building messages](#building-messages)
- [Receiving messages](#receiving-messages)
- [Validating messages](#validating-messages)
- [Errors: CALLERROR and CALLRESULTERROR](#errors-callerror-and-callresulterror)
- [OCPP 2.1: SEND messages](#ocpp-21-send-messages)
- [Examples](#examples)
- [Coming from solution-forest/ocpp-php](#coming-from-solution-forestocpp-php)
- [Development](#development)
- [Credits and license](#credits-and-license)

## Requirements and installation

- PHP 8.4 or newer

```bash
composer require vampire-energy/ocpp-php
```

## Supported versions

| `Version` case  | WebSocket subprotocol | Specification                                              | Namespace                 |
|-----------------|-----------------------|------------------------------------------------------------|---------------------------|
| `Version::V16`  | `ocpp1.6`             | OCPP 1.6 errata v4, including the security extension      | `VampireEnergy\Ocpp\V16`  |
| `Version::V201` | `ocpp2.0.1`           | OCPP 2.0.1 Edition 2 FINAL (2022-12-15), errata 2024-11    | `VampireEnergy\Ocpp\V201` |
| `Version::V21`  | `ocpp2.1`             | OCPP 2.1 Edition 2, errata 2026-09                         | `VampireEnergy\Ocpp\V21`  |

`Version` is backed by the OCPP-J subprotocol, so the subprotocol a connection negotiated gives its version:

```php
use VampireEnergy\Ocpp\Version;

$version = Version::from('ocpp1.6'); // Version::V16
```

OCPP 2.0.1 fixes all known issues of OCPP 2.0 and replaces it; there are no OCPP 2.0 classes.

## Quick start: answering a Charge Point

A Central System receives a BootNotification from a Charge Point and accepts it:

```php
use VampireEnergy\Ocpp\Exceptions\NotSupportedError;
use VampireEnergy\Ocpp\InvalidMessageException;
use VampireEnergy\Ocpp\JsonSchemaValidator;
use VampireEnergy\Ocpp\MessageParser;
use VampireEnergy\Ocpp\V16\CallResults\BootNotification as BootNotificationResult;
use VampireEnergy\Ocpp\V16\Calls\BootNotification;
use VampireEnergy\Ocpp\V16\Enums\RegistrationStatus;
use VampireEnergy\Ocpp\Version;

// [2, "19223201", "BootNotification", {"chargePointVendor": "Acme", "chargePointModel": "X1"}]
$frame = json_decode($text, true, flags: JSON_THROW_ON_ERROR);

try {
    $call = MessageParser::parse($frame, Version::V16); // a VampireEnergy\Ocpp\V16\Calls\BootNotification
} catch (InvalidMessageException $exception) {
    // The message breaks OCPP, e.g. a missing field: answer with its CALLERROR.
    $connection->send(json_encode($exception->error->toArray()));
    // [4, "19223201", "ProtocolError", "Payload for Action is incomplete", {"0": "The property chargePointModel is required"}]
    return;
}

$response = match (true) {
    $call instanceof BootNotification => new BootNotificationResult(
        uniqueId: $call->getUniqueId(),
        status: RegistrationStatus::Accepted,
        currentTime: gmdate('Y-m-d\TH:i:s\Z'),
        interval: 300,
    ),
    default => new NotSupportedError($call->getUniqueId()), // an OCPP action this Central System does not handle
};

JsonSchemaValidator::validate($response, Version::V16); // throws if the response breaks the schema

$connection->send(json_encode($response->toArray()));
// [3, "19223201", {"status": "Accepted", "currentTime": "2026-12-04T10:00:00Z", "interval": 300}]
```

This handles Calls; [Receiving messages](#receiving-messages) shows how to parse the CallResults that answer your own Calls.

## Messages and classes

Every OCPP-J message is an array whose first element is its type:

| Type | Message                | Array                                                     | Class                                   |
|------|------------------------|-----------------------------------------------------------|-----------------------------------------|
| 2    | CALL (request)         | `[2, UniqueId, action, payload]`                          | `Messages\Call` subclasses in `<Version>\Calls` |
| 3    | CALLRESULT (response)  | `[3, UniqueId, payload]`                                  | `Messages\CallResult` subclasses in `<Version>\CallResults` |
| 4    | CALLERROR              | `[4, UniqueId, errorCode, errorDescription, errorDetails]` | `Messages\CallError` subclasses in `VampireEnergy\Ocpp\Exceptions` |
| 5    | CALLRESULTERROR (2.1)  | `[5, UniqueId, errorCode, errorDescription, errorDetails]` | `Messages\CallError` subclasses in `VampireEnergy\Ocpp\Exceptions` |
| 6    | SEND (2.1)             | `[6, UniqueId, action, payload]`                          | `Messages\Send` subclasses in `V21\Calls` |

Each version namespace (`V16`, `V201`, `V21`) holds the classes generated from its schemas:

- `Calls`: one class per request, e.g. `V16\Calls\BootNotification`.
- `CallResults`: one class per response, with the same name as its request, e.g. `V16\CallResults\BootNotification`. Import one of the two under an alias when you use both.
- `Datatypes`: the nested objects of the payloads, e.g. `V16\Datatypes\IdTagInfo` or `V201\Datatypes\ChargingStationType`.
- `Enums`: backed enums of the allowed values, e.g. `V16\Enums\RegistrationStatus`.
- `Interfaces\OcppServiceInterface`: a static `handle<Action>(array $message): array` method per request and SEND message, to implement if you want one handler per action.

Every property is typed. Optional properties are nullable and default to `null`. A property limited to an enum is typed with its enum (`RegistrationStatus`), and a list of enum values with a list of cases: received values are converted to their cases, so a property holds the same type whether you built the message or received it.

## Building messages

Create a message with its constructor and named arguments. Required arguments come first, optional ones default to `null`, so PHP and static analysers catch a missing or mistyped argument before the message is sent.

### Calls

A Call gets a new UUID as its UniqueId, or the one you pass as `uniqueId:`:

```php
use VampireEnergy\Ocpp\V16\Calls\RemoteStartTransaction;

$call = new RemoteStartTransaction(idTag: 'RFID-1234', connectorId: 1);
$call = new RemoteStartTransaction(idTag: 'RFID-1234', uniqueId: 'my-own-id');

$call->getUniqueId(); // remember it: the CallResult answering this Call carries the same id
$call->getAction();   // "RemoteStartTransaction"
json_encode($call->toArray());
// [2, "0b6f8d1e-...", "RemoteStartTransaction", {"connectorId": 1, "idTag": "RFID-1234"}]
```

### CallResults

A CallResult takes the UniqueId of the Call it answers first:

```php
use VampireEnergy\Ocpp\V16\CallResults\Authorize as AuthorizeResult;
use VampireEnergy\Ocpp\V16\Datatypes\IdTagInfo;
use VampireEnergy\Ocpp\V16\Enums\AuthorizationStatus;

$result = new AuthorizeResult(
    uniqueId: $call->getUniqueId(),
    idTagInfo: new IdTagInfo(status: AuthorizationStatus::Accepted),
);
```

### Nested objects and lists

Nested objects are Datatypes, built the same way. A list takes a PHP list of Datatypes:

```php
use VampireEnergy\Ocpp\V201\Calls\SetVariables;
use VampireEnergy\Ocpp\V201\Datatypes\ComponentType;
use VampireEnergy\Ocpp\V201\Datatypes\SetVariableDataType;
use VampireEnergy\Ocpp\V201\Datatypes\VariableType;

$call = new SetVariables(setVariableData: [
    new SetVariableDataType(
        attributeValue: '300',
        component: new ComponentType(name: 'OCPPCommCtrlr'),
        variable: new VariableType(name: 'HeartbeatInterval'),
    ),
]);
```

### Serializing

`toArray()` returns the message array, ready for `json_encode()`. Optional properties left `null` are omitted, since no OCPP schema allows `null`; enum cases are written as their values.

## Receiving messages

`MessageParser::parse()` reads a received message, decoded with `json_decode($text, true)`: it checks the message against OCPP, then creates its object.

```php
use VampireEnergy\Ocpp\InvalidMessageException;
use VampireEnergy\Ocpp\MessageParser;

try {
    $message = MessageParser::parse($frame, Version::V16, $pending[$frame[1]] ?? null);
} catch (InvalidMessageException $exception) {
    $connection->send(json_encode($exception->error->toArray()));
    return;
}
```

It returns:

- for a CALL, the Call of the action it names, e.g. `V16\Calls\StatusNotification`; for an OCPP 2.1 SEND, its Send;
- for a CALLRESULT, the CallResult of the action it answers. A CALLRESULT does not name its action, so pass the action of the Call it answers as the third argument: keep the actions of the Calls you send, by UniqueId, until their answer arrives (`$pending` above);
- for a CALLERROR or CALLRESULTERROR, the class of its error code (see [Errors](#errors-callerror-and-callresulterror)).

### Invalid messages

A message that breaks OCPP throws an `InvalidMessageException`. Its `error` is the CALLERROR to answer with, carrying the UniqueId of the message, and its message is the error code and detail, e.g. `ProtocolError: The property status is required`:

| The message has                                                                   | CALLERROR                 |
|-----------------------------------------------------------------------------------|---------------------------|
| no UniqueId, an unknown message type, no action, or a payload that is not an object | `FormatViolation`         |
| an action the version does not have                                               | `NotImplemented`          |
| a missing required field                                                          | `ProtocolError`           |
| a value of the wrong type, like `"connectorId": "1"`, or a string that is too long | `TypeConstraintViolation` |
| a value the schema does not allow: an unknown enum value, an invalid date-time, an unknown property | `FormatViolation` |

A CALLERROR answers a Call: do not answer an invalid CALLRESULT with one (OCPP 2.1 has the CALLRESULTERROR for that).

`parse()` throws an `InvalidArgumentException` for what is a mistake of your code rather than of the message: a CALLRESULT without the action of its Call, or with an action that has no CallResult.

### What you get

Every required field of the object is set and has the type of its property:

- nested objects become their Datatype classes, and lists of objects lists of Datatypes;
- enum values become their enum cases: `$call->status === ChargePointStatus::Available`;
- absent optional fields are `null`.

### Without the schema check

`Call::fromArray()`, `CallResult::fromArray()` and `CallError::fromArray()` create the object of a received message without checking its JSON schema, and `fromPayload()` and `Datatype::fromArray()` create one from a payload alone:

```php
use VampireEnergy\Ocpp\Messages\Call;
use VampireEnergy\Ocpp\Messages\CallResult;
use VampireEnergy\Ocpp\V16\CallResults\Authorize as AuthorizeResult;
use VampireEnergy\Ocpp\V16\Calls\StatusNotification;
use VampireEnergy\Ocpp\V16\Datatypes\IdTagInfo;

$call = Call::fromArray([2, 'abc', 'StatusNotification', $payload], Version::V16);
$result = CallResult::fromArray([3, 'abc', $payload], 'Authorize', Version::V16);

$call = StatusNotification::fromPayload($payload, uniqueId: 'abc');
$result = AuthorizeResult::fromPayload('abc', $payload);
$idTagInfo = IdTagInfo::fromArray(['status' => 'Accepted']);
```

They still check what the PHP types can: a missing required field, a value of the wrong type or an unknown enum value throws the same `InvalidMessageException`, so an object is never half built. They do not check what only the schema can (date-time formats, string lengths, numeric ranges), and they ignore unknown fields.

## Validating messages

`JsonSchemaValidator` checks a message against the JSON schema of its action: a message object, or a received message as decoded JSON. The types of the PHP classes already ensure a message has the right shape; the schemas also check values, like date-time formats, maximum string lengths and enum values:

```php
use VampireEnergy\Ocpp\JsonSchemaValidator;

JsonSchemaValidator::validate($message, Version::V16);
// returns nothing, or throws an InvalidMessageException such as
// "FormatViolation: Payload currentTime is not valid: Invalid date-time ..."

$error = JsonSchemaValidator::check($message, Version::V16);
// null, or the CallError: FormatViolation, NotImplemented, ProtocolError or TypeConstraintViolation

$error = JsonSchemaValidator::check($frame, Version::V16, $action); // a received message; $action for a CALLRESULT
```

Validate the messages you build before sending them; `MessageParser::parse()` validates the messages you receive.

## Errors: CALLERROR and CALLRESULTERROR

The classes in `VampireEnergy\Ocpp\Exceptions` are CALLERROR messages, one per OCPP error code: `NotImplementedError`, `NotSupportedError`, `InternalError`, `ProtocolError`, `SecurityError`, `FormatViolationError` (`FormationViolationError` in OCPP 1.6), `PropertyConstraintViolationError`, `OccurrenceConstraintViolationError` (`OccurenceConstraintViolationError` in OCPP 1.6), `TypeConstraintViolationError` and `GenericError`. Despite the namespace, they are messages to send, not PHP exceptions to throw; the `InvalidMessageException` of an invalid message carries one:

```php
use VampireEnergy\Ocpp\Exceptions\InternalError;

$error = new InternalError($call->getUniqueId(), errorDescription: 'Database unavailable');
json_encode($error->toArray());
// [4, "abc", "InternalError", "Database unavailable", {}]
```

A received CALLERROR, or OCPP 2.1 CALLRESULTERROR, becomes the class of its error code (`UnknownCallErrorCodeError` for codes OCPP does not define):

```php
use VampireEnergy\Ocpp\Messages\CallError;

$error = CallError::fromArray([4, 'abc', 'NotSupported', 'Unknown action', []]);
$error->errorCode;           // "NotSupported"
$error->isCallResultError(); // true for a CALLRESULTERROR (5)
```

## OCPP 2.1: SEND messages

OCPP 2.1 adds SEND (6), a one-way message that is never answered, for instance `NotifyPeriodicEventStream`. SEND classes extend `Messages\Send`, a `Call`, and are built and received like Calls:

```php
use VampireEnergy\Ocpp\V21\Calls\NotifyPeriodicEventStream;

$send = new NotifyPeriodicEventStream(id: 1, pending: 0, basetime: '2026-12-04T10:00:00Z', data: $data);
json_encode($send->toArray()); // [6, "...", "NotifyPeriodicEventStream", {...}]
```

## Examples

The [examples](examples) directory holds runnable scripts. They are not part of the Composer package: run them from a clone, after `composer install`.

```bash
# A Central System and a Charge Point talking over a WebSocket (phrity/websocket)
php examples/v16/CentralSystem.php --port=8080 &
php examples/v16/ChargePoint.php --uri=ws://127.0.0.1:8080

php examples/v201/CentralSystem.php --port=8080 &
php examples/v201/ChargePoint.php --uri=ws://127.0.0.1:8080

# Parsing and validating messages, without a network
php examples/v16/FactoryMethodsExample.php
php examples/v201/FactoryMethodsExample.php
php examples/v21/NewInOcpp21Example.php
```

## Coming from solution-forest/ocpp-php

This package is based on [solution-forest/ocpp-php](https://github.com/solutionforest/ocpp-php). To migrate:

| solution-forest/ocpp-php                                   | vampire-energy/ocpp-php                                             |
|------------------------------------------------------------|---------------------------------------------------------------------|
| `SolutionForest\OcppPhp\Ocpp\v16\...`                       | `VampireEnergy\Ocpp\V16\...`                                        |
| `SolutionForest\OcppPhp\Ocpp\Messages\...`, `...\Ocpp\JsonSchemaValidator` | `VampireEnergy\Ocpp\Messages\...`, `VampireEnergy\Ocpp\JsonSchemaValidator` |
| Versions as strings: `'v1.6'`, `'v2.0.1'`, `'v2.1'`        | `Version::V16`, `Version::V201`, `Version::V21`                     |
| `new BootNotification($uniqueId)`, then assign properties  | `new BootNotification(uniqueId: ..., status: ..., ...)`             |
| `new BootNotification($uniqueId, $payload)` (CallResult)   | `BootNotification::fromPayload($uniqueId, $payload)`                |
| `new BootNotification($payload)` (Call)                    | `BootNotification::fromPayload($payload)`                           |
| `new IdTagInfo($data)` (Datatype)                          | `IdTagInfo::fromArray($data)`                                       |
| Numeric UniqueId, UUID with `OCPP_MESSAGE_UUID`            | Always a UUID                                                       |
| `JsonSchemaRegistry::createFromArray()`, `createCallFromArray()`, `createCallResultFromArray()` | `MessageParser::parse()`, which also checks the message; `Call::fromArray()`, `CallResult::fromArray()` |
| `JsonSchemaValidator::validate($message, $version, $throwException)`: `true` or a `CallError` | `validate()` throws an `InvalidMessageException`; `check()` returns the `CallError` or `null` |
| Received messages validated as `['messageTypeID' => ..., 'uniqueId' => ..., 'action' => ..., 'payload' => ...]` | As received: `[2, $uniqueId, $action, $payload]` |
| `JsonSchemaRegistry::loadSchema()`, `getSchema()` of an array                  | `JsonSchemaRegistry::findSchema()`, which returns `null` for an unknown action |
| A generic `Exception` for malformed messages                | `InvalidMessageException`, with the `CallError` to answer with      |
| Missing required fields left uninitialized                  | Rejected: `ProtocolError`                                           |
| Enum fields: the case or its string value (`string\|RegistrationStatus`) | The case only (`RegistrationStatus`); received values become cases |
| `JsonSchemaRegistry::findLatestVersion()`, version `'latest'` | Removed: pass a `Version`                                          |
| `v16\Enums\MessageTypeId`, `v201\Enums\MessageTypeId`       | `VampireEnergy\Ocpp\Messages\MessageTypeId`                         |
| `ChargePoint` interface, `bin/ocpp-php`                    | Removed                                                             |
| Numeric strings converted to numbers (`"1"` to `1`)        | Rejected: `TypeConstraintViolation`                                 |
| `NotImplemented` and `NotSupported` with each other's description | The descriptions of the OCPP specifications                  |
| No minimum PHP version                                     | PHP 8.4                                                             |

## Development

```
src/                 the package: runtime classes and the generated src/V16, src/V201, src/V21
resources/schemas/   the OCPP JSON schemas, unmodified (shipped: the validator reads them)
generator/           generates src/V16, src/V201 and src/V21 from the schemas (not shipped)
examples/            runnable examples (not shipped)
tests/               the test suite (not shipped)
```

### Generated classes

`Calls`, `CallResults`, `Datatypes`, `Enums` and `Interfaces` in `src/V16`, `src/V201` and `src/V21` are generated from `resources/schemas` by the generator in `generator/`, then formatted with Pint. Do not edit them by hand: change the generator and regenerate. CI regenerates every class and fails on any difference.

```bash
composer generate                          # every type of every version, then Pint
php generator/generate.php enum v21        # one type (all|enum|datatype|dataclass|interface)
                                           # of one version (all|v16|v201|v21), without Pint
```

To support a new schema edition, replace the files in `resources/schemas/<version>` and run `composer generate`. Core OCPP 1.6 schemas declare enums and objects inline: the generator names them from the `INLINE_ENUMS` and `INLINE_OBJECTS` maps in `generator/SchemaProcessor.php`, and fails on an inline type that has no name there.

### Checks

```bash
composer lint                 # apply Rector and Pint
composer test                 # run every check below
composer test:lint            # Pint and Rector have nothing to change
composer test:types           # PHPStan at level max
composer test:type-coverage   # 100% type coverage
composer test:unit            # Pest with 100% code coverage
```

`composer test:unit` measures code coverage with Xdebug. Install it once, for example on Ubuntu: `sudo apt install php8.4-xdebug` (use your PHP version).

Composer holds back package releases younger than 7 days (`config.policy.cooldown`), which needs Composer 2.11 or newer.

### Contributing

Contributions are welcome. Run `composer lint` and `composer test` before you open a pull request, and change the generator, not the generated classes.

## Credits and license

This package is based on [solution-forest/ocpp-php](https://github.com/solutionforest/ocpp-php) by Solution Forest, itself inspired by the Python [ocpp](https://github.com/mobilityhouse/ocpp) library by The Mobility House.

The package is licensed under the [MIT License](LICENSE).

The JSON schemas in `resources/schemas` are published by the [Open Charge Alliance](https://openchargealliance.org) and are © Open Charge Alliance. They are distributed unmodified, under the [Creative Commons Attribution-NoDerivatives 4.0 International](https://creativecommons.org/licenses/by-nd/4.0/) license.
