<?php

declare(strict_types=1);

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use VampireEnergy\Ocpp\JsonSchemaRegistry;
use VampireEnergy\Ocpp\V16\Calls\Heartbeat as V16Heartbeat;
use VampireEnergy\Ocpp\V201\Calls\Heartbeat;
use VampireEnergy\Ocpp\V21\CallResults\Heartbeat as HeartbeatResult;
use VampireEnergy\Ocpp\V21\Calls\NotifyPeriodicEventStream;
use VampireEnergy\Ocpp\Version;

final class JsonSchemaRegistryTest extends TestCase
{
    /**
     * @return iterable<string, array{'Calls'|'CallResults', Version}>
     */
    public static function provideHeartbeatSchemas(): iterable
    {
        foreach (Version::cases() as $version) {
            yield "{$version->value} call" => ['Calls', $version];
            yield "{$version->value} call result" => ['CallResults', $version];
        }
    }

    public function test_an_unknown_action_has_no_schema(): void
    {
        self::assertNull(new JsonSchemaRegistry()->findSchema('Bogus', 'Calls', Version::V21));
    }

    public function test_an_empty_action_has_no_schema(): void
    {
        self::assertNull(new JsonSchemaRegistry()->findSchema('', 'Calls', Version::V21));
    }

    /**
     * The action of a received message names a schema file: it cannot reach other files.
     */
    public function test_an_action_with_a_path_has_no_schema(): void
    {
        self::assertIsArray(new JsonSchemaRegistry()->findSchema('Heartbeat', 'Calls', Version::V201));
        self::assertNull(new JsonSchemaRegistry()->findSchema('../v201/Heartbeat', 'Calls', Version::V201));
    }

    /**
     * OCPP 1.6 Call schemas have no suffix, like OCPP 2.1 SEND schemas: they are not SEND schemas.
     */
    public function test_ocpp_16_has_no_send_schemas(): void
    {
        self::assertIsArray(new JsonSchemaRegistry()->findSchema('Heartbeat', 'Calls', Version::V16));
        self::assertNull(new JsonSchemaRegistry()->findSchema('Heartbeat', 'Sends', Version::V16));
    }

    public function test_a_message_object_of_another_version_has_no_schema(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessageIs('ocpp2.0.1 has no schema for the Sends NotifyPeriodicEventStream');

        new JsonSchemaRegistry()->getSchema(new NotifyPeriodicEventStream(data: [], id: 1, pending: 0, basetime: '2026-01-01T00:00:00Z'), Version::V201);
    }

    /**
     * Calls load <Action>Request.json (<Action>.json in OCPP 1.6), CallResults <Action>Response.json.
     *
     * @param  'Calls'|'CallResults'  $type
     */
    #[DataProvider('provideHeartbeatSchemas')]
    public function test_schema_file_of_an_action(string $type, Version $version): void
    {
        $schema = new JsonSchemaRegistry()->findSchema('Heartbeat', $type, $version);
        $properties = $schema['properties'] ?? null;

        self::assertIsArray($properties);
        self::assertSame($type === 'CallResults', array_key_exists('currentTime', $properties));
    }

    public function test_schema_of_a_send_message_has_no_suffix(): void
    {
        $schema = new JsonSchemaRegistry()->getSchema(new NotifyPeriodicEventStream(data: [], id: 1, pending: 0, basetime: '2026-01-01T00:00:00Z'), Version::V21);

        self::assertSame('urn:OCPP:Cp:2:2025:1:NotifyPeriodicEventStream', $schema['$id'] ?? null);
    }

    public function test_schema_of_message_objects(): void
    {
        $registry = new JsonSchemaRegistry();

        self::assertSame('OCPP 2.0.1 FINAL', $registry->getSchema(new Heartbeat(), Version::V201)['comment'] ?? null);
        self::assertSame('HeartbeatRequest', $registry->getSchema(new V16Heartbeat(), Version::V16)['title'] ?? null);
        self::assertSame(
            'urn:OCPP:Cp:2:2025:1:HeartbeatResponse',
            $registry->getSchema(new HeartbeatResult('id', currentTime: '2026-01-01T00:00:00Z'), Version::V21)['$id'] ?? null,
        );
    }
}
