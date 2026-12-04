<?php

declare(strict_types=1);

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use VampireEnergy\Ocpp\JsonSchemaValidator;
use VampireEnergy\Ocpp\Messages\Call;
use VampireEnergy\Ocpp\Messages\CallResult;
use VampireEnergy\Ocpp\Messages\Message;
use VampireEnergy\Ocpp\V16\CallResults\GetConfiguration;
use VampireEnergy\Ocpp\V16\Calls\DataTransfer;
use VampireEnergy\Ocpp\V201\CallResults\Authorize;
use VampireEnergy\Ocpp\V201\Calls\BootNotification;
use VampireEnergy\Ocpp\V201\Calls\Heartbeat;
use VampireEnergy\Ocpp\V201\Enums\AuthorizeCertificateStatus;
use VampireEnergy\Ocpp\Version;

/**
 * Optional (non-required) properties of generated Calls and CallResults default to null,
 * and null values never end up in the serialized payload (no OCPP schema allows null).
 */
final class OptionalPropertiesTest extends TestCase
{
    /**
     * @return iterable<string, array{Message, Version, list<string>}>
     */
    public static function provideMessagesWithAbsentOptionals(): iterable
    {
        yield 'v1.6 GetConfiguration result' => [
            GetConfiguration::fromPayload('id-1', []),
            Version::V16,
            ['configurationKey', 'unknownKey'],
        ];

        yield 'v1.6 DataTransfer call' => [
            DataTransfer::fromPayload(['vendorId' => 'Acme']),
            Version::V16,
            ['messageId', 'data'],
        ];

        yield 'v2.0.1 Authorize result' => [
            Authorize::fromPayload('id-2', ['idTokenInfo' => ['status' => 'Accepted']]),
            Version::V201,
            ['customData', 'certificateStatus'],
        ];

        yield 'v2.0.1 Heartbeat call' => [
            new Heartbeat(),
            Version::V201,
            ['customData'],
        ];

        yield 'v2.1 Authorize result' => [
            VampireEnergy\Ocpp\V21\CallResults\Authorize::fromPayload('id-3', ['idTokenInfo' => ['status' => 'Accepted']]),
            Version::V21,
            ['certificateStatus', 'allowedEnergyTransfer', 'tariff', 'customData'],
        ];

        yield 'v2.1 DataTransfer call' => [
            VampireEnergy\Ocpp\V21\Calls\DataTransfer::fromPayload(['vendorId' => 'Acme']),
            Version::V21,
            ['messageId', 'data', 'customData'],
        ];
    }

    /**
     * @param  list<string>  $optionals
     */
    #[DataProvider('provideMessagesWithAbsentOptionals')]
    public function test_absent_optional_properties_read_as_null(Message $message, Version $version, array $optionals): void
    {
        foreach ($optionals as $property) {
            self::assertNull($message->{$property}, "{$property} should default to null");
        }
    }

    /**
     * @param  list<string>  $optionals
     */
    #[DataProvider('provideMessagesWithAbsentOptionals')]
    public function test_absent_optional_properties_are_omitted_from_payload(Call|CallResult $message, Version $version, array $optionals): void
    {
        $payload = (array) $message->getPayload();

        foreach ($optionals as $property) {
            self::assertArrayNotHasKey($property, $payload, "{$property} should not be serialized");
        }

        self::assertNull(JsonSchemaValidator::check($message, $version));
    }

    public function test_optional_property_explicitly_set_to_null_is_omitted(): void
    {
        $call = BootNotification::fromPayload([
            'reason' => 'PowerUp',
            'chargingStation' => ['model' => 'M1', 'vendorName' => 'Acme'],
        ]);
        $call->customData = null;

        self::assertSame(
            '[2,"'.$call->uniqueId.'","BootNotification",{"chargingStation":{"model":"M1","vendorName":"Acme"},"reason":"PowerUp"}]',
            json_encode($call->toArray()),
        );
        self::assertNull(JsonSchemaValidator::check($call, Version::V201));
    }

    public function test_set_optional_values_are_still_serialized(): void
    {
        $result = Authorize::fromPayload('id-4', [
            'idTokenInfo' => ['status' => 'Accepted'],
            'certificateStatus' => 'Accepted',
        ]);

        $payload = (array) $result->getPayload();

        self::assertSame(AuthorizeCertificateStatus::Accepted, $payload['certificateStatus']);
        self::assertInstanceOf(CallResult::class, $result);
        self::assertNull(JsonSchemaValidator::check($result, Version::V201));
    }

    public function test_required_properties_have_no_default(): void
    {
        $property = new ReflectionProperty(BootNotification::class, 'reason');

        self::assertFalse($property->hasDefaultValue(), 'required properties must stay uninitialized until set');
    }
}
