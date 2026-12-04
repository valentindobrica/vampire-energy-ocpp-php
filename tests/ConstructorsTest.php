<?php

declare(strict_types=1);

require_once __DIR__.'/Support/JsonSchemaExampleFactory.php';

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Ramsey\Uuid\Uuid;
use VampireEnergy\Ocpp\Datatype;
use VampireEnergy\Ocpp\JsonSchemaValidator;
use VampireEnergy\Ocpp\MessageParser;
use VampireEnergy\Ocpp\Messages\Call;
use VampireEnergy\Ocpp\Messages\Message;
use VampireEnergy\Ocpp\V16\CallResults\BootNotification as BootNotificationResult;
use VampireEnergy\Ocpp\V16\Calls\StartTransaction;
use VampireEnergy\Ocpp\V16\Datatypes\IdTagInfo;
use VampireEnergy\Ocpp\V16\Enums\AuthorizationStatus;
use VampireEnergy\Ocpp\V16\Enums\RegistrationStatus;
use VampireEnergy\Ocpp\V201\Calls\SetVariables;
use VampireEnergy\Ocpp\V201\Datatypes\ComponentType;
use VampireEnergy\Ocpp\V201\Datatypes\SetVariableDataType;
use VampireEnergy\Ocpp\V201\Datatypes\VariableType;
use VampireEnergy\Ocpp\Version;

/**
 * The generated classes take their payload as constructor arguments, so messages can be
 * built with named arguments: new BootNotification(uniqueId: $id, status: ..., ...).
 */
final class ConstructorsTest extends TestCase
{
    /**
     * @return iterable<string, array{string, Version, string, int}>
     */
    public static function provideMessageSchemas(): iterable
    {
        foreach (Version::cases() as $version) {
            foreach (glob($version->schemaDirectory().'/*.json') ?: [] as $schemaFile) {
                $name = basename($schemaFile, '.json');
                $isResponse = str_ends_with($name, 'Response');
                $action = preg_replace('/(Request|Response)$/', '', $name) ?? $name;
                $type = $isResponse ? 3 : (($version !== Version::V16 && $action === $name) ? 6 : 2);

                yield "{$version->name}/{$name}" => [$schemaFile, $version, $action, $type];
            }
        }
    }

    /**
     * @return iterable<string, array{class-string}>
     */
    public static function provideGeneratedClasses(): iterable
    {
        foreach (Version::cases() as $version) {
            foreach (['Calls', 'CallResults', 'Datatypes'] as $kind) {
                foreach (glob(dirname(__DIR__)."/src/{$version->name}/{$kind}/*.php") ?: [] as $file) {
                    /** @var class-string $class */
                    $class = $version->namespace()."\\{$kind}\\".basename($file, '.php');

                    yield "{$version->name}/{$kind}/".basename($file, '.php') => [$class];
                }
            }
        }
    }

    /**
     * A received message, rebuilt with the constructors of its class and of its nested
     * Datatypes, serializes to the same JSON.
     */
    #[DataProvider('provideMessageSchemas')]
    public function test_every_message_can_be_built_with_named_arguments(string $schemaFile, Version $version, string $action, int $type): void
    {
        $schema = json_decode((string) file_get_contents($schemaFile), true);
        self::assertIsArray($schema);
        $payload = JsonSchemaExampleFactory::createPayload($schema);

        $received = $type === 3
            ? MessageParser::parse([3, 'id', $payload], $version, $action)
            : MessageParser::parse([$type, 'id', $action, $payload], $version);
        self::assertInstanceOf(Message::class, $received);

        $built = self::rebuild($received);

        self::assertInstanceOf($received::class, $built);
        self::assertSame(json_encode($received->toArray()), json_encode($built->toArray()));
        self::assertNull(JsonSchemaValidator::check($built, $version));
    }

    /**
     * Every constructor assigns each argument to the property of the same name, and leaves
     * the optional ones null when they are not given.
     *
     * @param  class-string  $class
     */
    #[DataProvider('provideGeneratedClasses')]
    public function test_every_constructor_sets_the_properties_of_its_arguments(string $class): void
    {
        $arguments = self::requiredArguments($class);
        $instance = new $class(...$arguments);

        foreach ($arguments as $name => $value) {
            if ($name === 'uniqueId') {
                self::assertInstanceOf(Message::class, $instance);
                self::assertSame($value, $instance->getUniqueId());
            } else {
                self::assertSame($value, $instance->{$name}, "{$class}::\${$name}");
            }
        }

        foreach (new ReflectionClass($class)->getProperties() as $property) {
            if (! array_key_exists($property->getName(), $arguments) && $property->hasDefaultValue()) {
                self::assertSame($property->getDefaultValue(), $property->getValue($instance), "{$class}::\${$property->getName()}");
            }
        }
    }

    public function test_a_call_result_built_with_named_arguments(): void
    {
        $result = new BootNotificationResult(
            uniqueId: 'id-1',
            status: RegistrationStatus::Accepted,
            currentTime: '2026-01-01T00:00:00Z',
            interval: 300,
        );

        self::assertSame('[3,"id-1",{"status":"Accepted","currentTime":"2026-01-01T00:00:00Z","interval":300}]', json_encode($result->toArray()));
        self::assertNull(JsonSchemaValidator::check($result, Version::V16));
    }

    public function test_a_call_gets_a_uuid_unless_given_one(): void
    {
        $call = new StartTransaction(connectorId: 1, idTag: 'TAG', meterStart: 0, timestamp: '2026-01-01T00:00:00Z');

        self::assertTrue(Uuid::isValid($call->getUniqueId()));
        self::assertNull($call->reservationId);
        self::assertSame('id-1', new StartTransaction(1, 'TAG', 0, '2026-01-01T00:00:00Z', uniqueId: 'id-1')->getUniqueId());
    }

    public function test_nested_datatypes_and_lists_are_built_with_named_arguments(): void
    {
        $call = new SetVariables(setVariableData: [
            new SetVariableDataType(
                attributeValue: '300',
                component: new ComponentType(name: 'OCPPCommCtrlr'),
                variable: new VariableType(name: 'HeartbeatInterval'),
            ),
        ], uniqueId: 'id-1');

        self::assertSame(
            '[2,"id-1","SetVariables",{"setVariableData":[{"attributeValue":"300","component":{"name":"OCPPCommCtrlr"},"variable":{"name":"HeartbeatInterval"}}]}]',
            json_encode($call->toArray()),
        );
        self::assertNull(JsonSchemaValidator::check($call, Version::V201));
    }

    public function test_a_missing_required_argument_is_an_error(): void
    {
        $this->expectException(ArgumentCountError::class);

        new ReflectionClass(IdTagInfo::class)->newInstanceArgs(['expiryDate' => '2026-01-01T00:00:00Z']);
    }

    public function test_optional_arguments_default_to_null(): void
    {
        $idTagInfo = new IdTagInfo(status: AuthorizationStatus::Accepted);

        self::assertNull($idTagInfo->expiryDate);
        self::assertNull($idTagInfo->parentIdTag);
        self::assertSame('{"status":"Accepted"}', json_encode($idTagInfo));
    }

    public function test_abstract_classes_cannot_be_created_from_a_payload(): void
    {
        $this->expectException(LogicException::class);
        $this->expectExceptionMessageIs('Cannot create an instance of the abstract class '.Call::class.', use one of its subclasses.');

        Call::fromPayload([]);
    }

    /**
     * Arguments for the required parameters of a constructor, one value per type.
     *
     * @param  class-string  $class
     * @return array<string, mixed>
     */
    private static function requiredArguments(string $class): array
    {
        $constructor = new ReflectionClass($class)->getConstructor();
        $arguments = [];

        foreach ($constructor?->getParameters() ?? [] as $parameter) {
            if (! $parameter->isOptional()) {
                $arguments[$parameter->getName()] = self::valueOf($parameter->getType(), $parameter->getName());
            }
        }

        return $arguments;
    }

    private static function valueOf(?ReflectionType $type, string $name): mixed
    {
        // string|SomeEnum: the enum case, as a caller would pass it.
        if ($type instanceof ReflectionUnionType) {
            foreach ($type->getTypes() as $member) {
                if ($member instanceof ReflectionNamedType && enum_exists($member->getName())) {
                    return self::valueOf($member, $name);
                }
            }
        }

        $typeName = $type instanceof ReflectionNamedType ? $type->getName() : 'mixed';

        return match (true) {
            $name === 'uniqueId' => 'id-1',
            $typeName === 'int' => 7,
            $typeName === 'float' => 1.5,
            $typeName === 'bool' => true,
            $typeName === 'array' => [],
            $typeName === 'object' => new stdClass(),
            enum_exists($typeName) && is_subclass_of($typeName, BackedEnum::class) => $typeName::cases()[0],
            is_subclass_of($typeName, Datatype::class) => new $typeName(...self::requiredArguments($typeName)),
            default => 'text',
        };
    }

    /**
     * Build a message or Datatype again from its properties, with its constructor.
     *
     * @template T of object
     *
     * @param  T  $object
     * @return T
     */
    private static function rebuild(object $object): object
    {
        if (! $object instanceof Message && ! $object instanceof Datatype) {
            return $object;
        }

        $arguments = [];
        foreach (get_object_vars($object) as $name => $value) {
            $arguments[$name] = match (true) {
                is_array($value) => array_map(static fn (mixed $item): mixed => is_object($item) ? self::rebuild($item) : $item, $value),
                is_object($value) => self::rebuild($value),
                default => $value,
            };
        }

        unset($arguments['messageTypeID']);

        return new ($object::class)(...$arguments);
    }
}
