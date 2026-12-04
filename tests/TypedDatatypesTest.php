<?php

declare(strict_types=1);

use VampireEnergy\Ocpp\Messages\CallResult;
use VampireEnergy\Ocpp\V16\CallResults\Authorize;
use VampireEnergy\Ocpp\V16\CallResults\GetCompositeSchedule as V16GetCompositeSchedule;
use VampireEnergy\Ocpp\V16\Datatypes\ChargingSchedule;
use VampireEnergy\Ocpp\V16\Datatypes\ChargingSchedulePeriod;
use VampireEnergy\Ocpp\V16\Datatypes\IdTagInfo;
use VampireEnergy\Ocpp\V201\CallResults\GetCompositeSchedule as V201GetCompositeSchedule;
use VampireEnergy\Ocpp\V201\Datatypes\ChargingSchedulePeriodType;
use VampireEnergy\Ocpp\V201\Datatypes\CompositeScheduleType;
use VampireEnergy\Ocpp\V21\Calls\BootNotification;
use VampireEnergy\Ocpp\V21\Datatypes\ChargingStationType;
use VampireEnergy\Ocpp\Version;

require_once __DIR__.'/Support/JsonSchemaExampleFactory.php';

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use VampireEnergy\Ocpp\Datatype;
use VampireEnergy\Ocpp\JsonSchemaValidator;
use VampireEnergy\Ocpp\MessageParser;
use VampireEnergy\Ocpp\Messages\Message;
use VampireEnergy\Ocpp\V16\Enums\AuthorizationStatus;

/**
 * Nested JSON objects are hydrated into the generated Datatype classes at every depth,
 * and serialize back to exactly the JSON that came in.
 */
final class TypedDatatypesTest extends TestCase
{
    /**
     * @return iterable<string, array{string, Version, string, int}>
     */
    public static function provideMessageSchemas(): iterable
    {
        foreach (['v16' => Version::V16, 'v201' => Version::V201, 'v21' => Version::V21] as $dir => $version) {
            foreach (glob(dirname(__DIR__)."/resources/schemas/{$dir}/*.json") ?: [] as $schemaFile) {
                $name = basename($schemaFile, '.json');
                $isResponse = str_ends_with($name, 'Response');
                $action = preg_replace('/(Request|Response)$/', '', $name) ?? $name;
                $type = $isResponse ? 3 : (($dir !== 'v16' && $action === $name) ? 6 : 2);

                yield "{$dir}/{$name}" => [$schemaFile, $version, $action, $type];
            }
        }
    }

    public function test_v16_nested_objects_are_typed_at_every_depth(): void
    {
        $result = $this->receiveResult(V16GetCompositeSchedule::class, Version::V16, 'GetCompositeSchedule', [
            'status' => 'Accepted',
            'connectorId' => 1,
            'chargingSchedule' => [
                'chargingRateUnit' => 'A',
                'chargingSchedulePeriod' => [['startPeriod' => 0, 'limit' => 16.5]],
            ],
        ]);

        self::assertInstanceOf(ChargingSchedule::class, $result->chargingSchedule);
        self::assertInstanceOf(ChargingSchedulePeriod::class, $result->chargingSchedule->chargingSchedulePeriod[0]);
        self::assertSame(16.5, $result->chargingSchedule->chargingSchedulePeriod[0]->limit);
        self::assertNull($result->chargingSchedule->duration);
    }

    public function test_v16_id_tag_info_is_typed(): void
    {
        $result = $this->receiveResult(Authorize::class, Version::V16, 'Authorize', ['idTagInfo' => ['status' => 'Accepted']]);

        self::assertInstanceOf(IdTagInfo::class, $result->idTagInfo);
        self::assertSame(AuthorizationStatus::Accepted, $result->idTagInfo->status);
        self::assertStringContainsString(
            'AuthorizationStatus',
            (string) new ReflectionProperty($result->idTagInfo, 'status')->getType(),
        );
    }

    public function test_v201_nested_objects_use_the_generated_datatypes(): void
    {
        $result = $this->receiveResult(V201GetCompositeSchedule::class, Version::V201, 'GetCompositeSchedule', [
            'status' => 'Accepted',
            'schedule' => [
                'evseId' => 1,
                'duration' => 60,
                'scheduleStart' => '2026-01-01T00:00:00Z',
                'chargingRateUnit' => 'A',
                'chargingSchedulePeriod' => [['startPeriod' => 0, 'limit' => 16.5]],
            ],
        ]);

        self::assertInstanceOf(CompositeScheduleType::class, $result->schedule);
        self::assertInstanceOf(ChargingSchedulePeriodType::class, $result->schedule->chargingSchedulePeriod[0]);
    }

    public function test_messages_can_be_built_from_datatype_objects(): void
    {
        $call = BootNotification::fromPayload([
            'reason' => 'PowerUp',
            'chargingStation' => ChargingStationType::fromArray([
                'model' => 'M1',
                'vendorName' => 'Acme',
            ]),
        ]);

        self::assertSame(
            '{"chargingStation":{"model":"M1","vendorName":"Acme"},"reason":"PowerUp"}',
            json_encode($call->getPayload()),
        );
        self::assertNull(JsonSchemaValidator::check($call, Version::V21));
    }

    public function test_only_free_form_objects_stay_untyped(): void
    {
        $untyped = [];

        foreach (['V16', 'V201', 'V21'] as $version) {
            foreach (['Calls', 'CallResults', 'Datatypes'] as $kind) {
                foreach (glob(dirname(__DIR__)."/src/{$version}/{$kind}/*.php") ?: [] as $file) {
                    /** @var class-string $class */
                    $class = "VampireEnergy\\Ocpp\\{$version}\\{$kind}\\".basename($file, '.php');
                    foreach (new ReflectionClass($class)->getProperties() as $property) {
                        $type = ltrim((string) $property->getType(), '?');
                        if ($type === 'object' && $property->getName() !== 'customData') {
                            $untyped[] = "{$class}::\${$property->getName()}";
                        }
                    }
                }
            }
        }

        self::assertSame([], $untyped, 'Object properties should be typed with a Datatype class');
    }

    #[DataProvider('provideMessageSchemas')]
    public function test_every_message_round_trips_through_its_classes(string $schemaFile, Version $version, string $action, int $type): void
    {
        $schema = json_decode((string) file_get_contents($schemaFile), true);
        self::assertIsArray($schema);
        $payload = JsonSchemaExampleFactory::createPayload($schema);

        $message = $type === 3
            ? MessageParser::parse([3, 'id', $payload], $version, $action)
            : MessageParser::parse([$type, 'id', $action, $payload], $version);

        self::assertInstanceOf(Message::class, $message);
        self::assertNull(JsonSchemaValidator::check($message, $version));
        self::assertEquals(
            json_decode((string) json_encode($payload), true),
            json_decode((string) json_encode($message->getPayload()), true),
        );
    }

    public function test_datatypes_extend_the_shared_base(): void
    {
        $datatypes = glob(__DIR__.'/../src/V*/Datatypes/*.php') ?: [];
        self::assertNotEmpty($datatypes);

        foreach ($datatypes as $file) {
            $class = 'VampireEnergy\\Ocpp\\'.basename(dirname($file, 2)).'\\Datatypes\\'.basename($file, '.php');
            self::assertTrue(is_subclass_of($class, Datatype::class), "{$class} should extend Datatype");
        }
    }

    /**
     * Parse a CallResult as it arrives from the network: JSON-encoded, then decoded to arrays.
     *
     * @template T of CallResult
     *
     * @param  class-string<T>  $class
     * @param  array<string, mixed>  $payload
     * @return T
     */
    private function receiveResult(string $class, Version $version, string $action, array $payload): CallResult
    {
        $message = json_decode((string) json_encode([3, 'id', $payload]), true);
        self::assertIsArray($message);

        $result = MessageParser::parse($message, $version, $action);
        self::assertInstanceOf($class, $result);

        return $result;
    }
}
