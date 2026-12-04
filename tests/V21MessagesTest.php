<?php

declare(strict_types=1);

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use VampireEnergy\Ocpp\Exceptions\InternalError;
use VampireEnergy\Ocpp\InvalidMessageException;
use VampireEnergy\Ocpp\JsonSchemaValidator;
use VampireEnergy\Ocpp\MessageParser;
use VampireEnergy\Ocpp\Messages\Call;
use VampireEnergy\Ocpp\Messages\CallError;
use VampireEnergy\Ocpp\Messages\Send;
use VampireEnergy\Ocpp\V201\Calls\MeterValues;
use VampireEnergy\Ocpp\V21\CallResults\BootNotification as BootNotificationResult;
use VampireEnergy\Ocpp\V21\Calls\BootNotification;
use VampireEnergy\Ocpp\V21\Calls\CostUpdated;
use VampireEnergy\Ocpp\V21\Calls\NotifyPeriodicEventStream;
use VampireEnergy\Ocpp\V21\Enums\BootReason;
use VampireEnergy\Ocpp\Version;

final class V21MessagesTest extends TestCase
{
    /**
     * Guards against generated classes that fail to load, e.g. a class importing
     * an enum with the same short name ("Cannot declare class ... already in use").
     *
     * @return iterable<string, array{string}>
     */
    public static function provideGeneratedClasses(): iterable
    {
        $root = __DIR__.'/../src';

        foreach (['V16', 'V201', 'V21'] as $version) {
            foreach (['Calls', 'CallResults', 'Datatypes', 'Enums'] as $kind) {
                foreach (glob("{$root}/{$version}/{$kind}/*.php") ?: [] as $file) {
                    $class = "VampireEnergy\\Ocpp\\{$version}\\{$kind}\\".basename($file, '.php');
                    yield "{$version}/{$kind}/".basename($file, '.php') => [$class];
                }
            }
        }
    }

    #[DataProvider('provideGeneratedClasses')]
    public function test_generated_class_loads(string $class): void
    {
        self::assertTrue(class_exists($class) || enum_exists($class), "{$class} could not be loaded");
    }

    public function test_version_comes_from_the_websocket_subprotocol(): void
    {
        self::assertSame(Version::V21, Version::from('ocpp2.1'));
        self::assertSame('VampireEnergy\\Ocpp\\V21', Version::V21->namespace());
    }

    public function test_boot_notification_round_trip(): void
    {
        $raw = [2, 'boot-1', 'BootNotification', [
            'reason' => 'PowerUp',
            'chargingStation' => ['model' => 'M1', 'vendorName' => 'Vendor'],
        ]];

        $call = MessageParser::parse($raw, Version::V21);

        self::assertInstanceOf(BootNotification::class, $call);
        self::assertSame('boot-1', $call->uniqueId);
        self::assertNull(JsonSchemaValidator::check($call, Version::V21));
        self::assertSame(2, $call->toArray()[0]);
        self::assertSame('BootNotification', $call->toArray()[2]);

        $result = BootNotificationResult::fromPayload('boot-1', [
            'currentTime' => '2026-11-16T10:00:00Z',
            'interval' => 300,
            'status' => 'Accepted',
        ]);

        self::assertNull(JsonSchemaValidator::check($result, Version::V21));
    }

    public function test_enum_values_can_be_used_for_enum_properties(): void
    {
        $call = BootNotification::fromPayload(['reason' => 'Unknown', 'chargingStation' => ['model' => 'M1', 'vendorName' => 'Vendor']]);
        $call->reason = BootReason::PowerUp;

        self::assertSame(BootReason::PowerUp, $call->reason);
        self::assertNull(JsonSchemaValidator::check($call, Version::V21));
        self::assertStringContainsString('"reason":"PowerUp"', (string) json_encode($call->toArray()));
    }

    public function test_object_validation_handles_nested_arrays_of_objects_in_v201(): void
    {
        $call = MeterValues::fromPayload([
            'evseId' => 1,
            'meterValue' => [['timestamp' => '2026-01-01T00:00:00Z', 'sampledValue' => [['value' => 1]]]],
        ]);

        self::assertNull(JsonSchemaValidator::check($call, Version::V201));
    }

    public function test_decimal_number_fields_are_not_truncated(): void
    {
        $call = CostUpdated::fromPayload(['totalCost' => 12.75, 'transactionId' => 'tx-1']);

        self::assertSame(12.75, $call->totalCost);
        self::assertNull(JsonSchemaValidator::check($call, Version::V21));
    }

    public function test_send_message_is_parsed_and_serialized_with_type_6(): void
    {
        $raw = [6, 'send-1', 'NotifyPeriodicEventStream', [
            'id' => 1,
            'pending' => 0,
            'basetime' => '2026-11-16T10:00:00Z',
            'data' => [['t' => 0.5, 'v' => '230.1']],
        ]];

        $message = MessageParser::parse($raw, Version::V21);

        self::assertInstanceOf(NotifyPeriodicEventStream::class, $message);
        self::assertInstanceOf(Send::class, $message);
        self::assertInstanceOf(Call::class, $message);
        self::assertSame(6, $message->toArray()[0]);
        self::assertNull(JsonSchemaValidator::check($message, Version::V21));
    }

    public function test_send_schema_resolves_for_raw_array_validation(): void
    {
        $message = [6, 'send-2', 'NotifyPeriodicEventStream', ['id' => 1, 'pending' => 0, 'basetime' => '2026-11-16T10:00:00Z', 'data' => [['t' => 1, 'v' => 'x']]]];

        self::assertNull(JsonSchemaValidator::check($message, Version::V21));
    }

    public function test_send_message_type_rejected_for_regular_call_action(): void
    {
        $this->expectException(InvalidMessageException::class);
        $this->expectExceptionMessageIs('NotImplemented: The action BootNotification is not a Send of ocpp2.1');

        MessageParser::parse([6, 'x', 'BootNotification', []], Version::V21);
    }

    public function test_call_result_error_is_parsed_and_round_trips(): void
    {
        $raw = [5, 'cre-1', 'InternalError', 'Could not process result', ['reason' => 'db']];

        $error = MessageParser::parse($raw, Version::V21);

        self::assertInstanceOf(CallError::class, $error);
        self::assertInstanceOf(InternalError::class, $error);
        self::assertTrue($error->isCallResultError());
        self::assertSame(5, $error->toArray()[0]);
        self::assertNull(JsonSchemaValidator::check($error, Version::V21));
        self::assertNull(JsonSchemaValidator::check($raw, Version::V21));
    }

    public function test_call_error_is_not_flagged_as_call_result_error(): void
    {
        $error = CallError::fromArray([4, 'ce-1', 'InternalError', '', []]);

        self::assertFalse($error->isCallResultError());
        self::assertSame(4, $error->toArray()[0]);
    }
}
