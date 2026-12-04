<?php

declare(strict_types=1);

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use VampireEnergy\Ocpp\Datatype;
use VampireEnergy\Ocpp\Exceptions\FormatViolationError;
use VampireEnergy\Ocpp\Exceptions\ProtocolError;
use VampireEnergy\Ocpp\Exceptions\TypeConstraintViolationError;
use VampireEnergy\Ocpp\InvalidMessageException;
use VampireEnergy\Ocpp\Messages\CallError;
use VampireEnergy\Ocpp\V16\CallResults\Authorize;
use VampireEnergy\Ocpp\V16\Calls\BootNotification;
use VampireEnergy\Ocpp\V16\Calls\MeterValues;
use VampireEnergy\Ocpp\V16\Datatypes\IdTagInfo;
use VampireEnergy\Ocpp\V16\Enums\AuthorizationStatus;
use VampireEnergy\Ocpp\V201\Calls\GetReport;
use VampireEnergy\Ocpp\V201\Calls\Heartbeat;
use VampireEnergy\Ocpp\V201\Enums\ComponentCriterion;

/**
 * A Datatype as a library user may write it: a property without a native type.
 */
final class UntypedPropertyDatatype extends Datatype
{
    /**
     * @var mixed
     */
    public $anything;
}

/**
 * How decoded JSON is assigned to message properties: each value is converted to the type of its
 * property, and a payload that does not fit the class is rejected with the CallError to answer.
 */
final class HydrationTest extends TestCase
{
    /**
     * @return iterable<string, array{Closure(): mixed, class-string<CallError>, string}>
     */
    public static function provideInvalidPayloads(): iterable
    {
        yield 'missing required property' => [
            static fn (): BootNotification => BootNotification::fromPayload(['chargePointVendor' => 'Acme'], 'u1'),
            ProtocolError::class,
            'The property chargePointModel is required',
        ];

        yield 'missing required property of a nested object' => [
            static fn (): Authorize => Authorize::fromPayload('u1', ['idTagInfo' => ['expiryDate' => '2026-01-01T00:00:00Z']]),
            ProtocolError::class,
            'The property idTagInfo.status is required',
        ];

        yield 'missing required property in a list' => [
            static fn (): MeterValues => MeterValues::fromPayload(['connectorId' => 1, 'meterValue' => [['timestamp' => '2026-01-01T00:00:00Z', 'sampledValue' => [[]]]]], 'u1'),
            ProtocolError::class,
            'The property meterValue[0].sampledValue[0].value is required',
        ];

        yield 'string for an integer' => [
            static fn (): MeterValues => MeterValues::fromPayload(['connectorId' => '1', 'meterValue' => []], 'u1'),
            TypeConstraintViolationError::class,
            'The property connectorId must be of type int, string given',
        ];

        yield 'null for a required property' => [
            static fn (): BootNotification => BootNotification::fromPayload(['chargePointVendor' => 'Acme', 'chargePointModel' => null], 'u1'),
            TypeConstraintViolationError::class,
            'The property chargePointModel must be of type string, null given',
        ];

        yield 'unknown enum value' => [
            static fn (): Authorize => Authorize::fromPayload('u1', ['idTagInfo' => ['status' => 'Maybe']]),
            FormatViolationError::class,
            'The property idTagInfo.status must be one of Accepted, Blocked, Expired, Invalid, ConcurrentTx, "Maybe" given',
        ];

        yield 'number for an enum' => [
            static fn (): Authorize => Authorize::fromPayload('u1', ['idTagInfo' => ['status' => 1.5]]),
            TypeConstraintViolationError::class,
            'The property idTagInfo.status must be of type string, float given',
        ];

        yield 'unknown enum value in a list' => [
            static fn (): GetReport => GetReport::fromPayload(['requestId' => 1, 'componentCriteria' => ['Active', 'Sleeping']], 'u1'),
            FormatViolationError::class,
            'The property componentCriteria[1] must be one of Active, Available, Enabled, Problem, "Sleeping" given',
        ];

        yield 'object for a list' => [
            static fn (): MeterValues => MeterValues::fromPayload(['connectorId' => 1, 'meterValue' => ['timestamp' => '2026-01-01T00:00:00Z']], 'u1'),
            TypeConstraintViolationError::class,
            'The property meterValue must be a list, object given',
        ];

        yield 'list for an object' => [
            static fn (): Authorize => Authorize::fromPayload('u1', ['idTagInfo' => [['status' => 'Accepted']]]),
            TypeConstraintViolationError::class,
            'The property idTagInfo must be an object, list given',
        ];

        yield 'string for an object' => [
            static fn (): Authorize => Authorize::fromPayload('u1', ['idTagInfo' => 'Accepted']),
            TypeConstraintViolationError::class,
            'The property idTagInfo must be an object, string given',
        ];
    }

    /**
     * @param  Closure(): mixed  $hydrate
     * @param  class-string<CallError>  $error
     */
    #[DataProvider('provideInvalidPayloads')]
    public function test_a_payload_that_does_not_fit_is_rejected(Closure $hydrate, string $error, string $detail): void
    {
        try {
            $hydrate();
            self::fail('The payload must be rejected');
        } catch (InvalidMessageException $invalidMessageException) {
            self::assertInstanceOf($error, $invalidMessageException->error);
            self::assertSame('u1', $invalidMessageException->error->getUniqueId());
            self::assertSame([$detail], $invalidMessageException->error->errorDetails);
        }
    }

    public function test_a_datatype_error_has_no_unique_id(): void
    {
        try {
            IdTagInfo::fromArray([]);
            self::fail('The payload must be rejected');
        } catch (InvalidMessageException $invalidMessageException) {
            self::assertSame('', $invalidMessageException->error->getUniqueId());
            self::assertSame('ProtocolError: The property status is required', $invalidMessageException->getMessage());
        }
    }

    public function test_enum_values_become_cases(): void
    {
        $call = GetReport::fromPayload(['requestId' => 1, 'componentCriteria' => ['Active', 'Problem']]);

        self::assertSame([ComponentCriterion::Active, ComponentCriterion::Problem], $call->componentCriteria);
        self::assertSame('{"requestId":1,"componentCriteria":["Active","Problem"]}', json_encode($call->getPayload()));
    }

    public function test_objects_already_built_are_kept(): void
    {
        $idTagInfo = new IdTagInfo(status: AuthorizationStatus::Accepted);

        $result = Authorize::fromPayload('u1', ['idTagInfo' => $idTagInfo]);

        self::assertSame($idTagInfo, $result->idTagInfo);
    }

    public function test_null_is_accepted_for_optional_properties(): void
    {
        $result = Authorize::fromPayload('u1', ['idTagInfo' => ['status' => 'Accepted', 'parentIdTag' => null]]);

        self::assertNull($result->idTagInfo->parentIdTag);
    }

    public function test_the_payload_cannot_set_the_message_envelope(): void
    {
        $call = Heartbeat::fromPayload(['messageTypeID' => 3, 'uniqueId' => 'other'], 'u1');

        self::assertSame('[2,"u1","Heartbeat",{}]', json_encode($call->toArray()));
    }

    public function test_unknown_properties_are_ignored(): void
    {
        $call = Heartbeat::fromPayload(['bogus' => 1]);

        self::assertSame('{}', json_encode($call->getPayload()));
    }

    public function test_a_json_array_instead_of_an_object_sets_nothing(): void
    {
        $call = Heartbeat::fromPayload(['first', 'second']);

        self::assertSame('{}', json_encode($call->getPayload()));
    }

    public function test_free_form_objects_become_std_class(): void
    {
        $call = Heartbeat::fromPayload(['customData' => ['vendorId' => 'acme', 'level' => 3]]);

        self::assertInstanceOf(stdClass::class, $call->customData);
        self::assertSame('{"customData":{"vendorId":"acme","level":3}}', json_encode($call->getPayload()));
    }

    public function test_arrays_for_untyped_properties_are_kept_as_arrays(): void
    {
        $datatype = UntypedPropertyDatatype::fromArray(['anything' => ['a' => 1]]);

        self::assertSame(['a' => 1], $datatype->anything);
    }
}
