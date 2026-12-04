<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp;

use BackedEnum;
use InvalidArgumentException;
use JsonSchema\ConstraintError;
use JsonSchema\Constraints\BaseConstraint;
use JsonSchema\Constraints\Factory;
use JsonSchema\SchemaStorage;
use JsonSchema\Validator;
use JsonSerializable;
use VampireEnergy\Ocpp\Exceptions\FormatViolationError;
use VampireEnergy\Ocpp\Exceptions\NotImplementedError;
use VampireEnergy\Ocpp\Exceptions\ProtocolError;
use VampireEnergy\Ocpp\Exceptions\TypeConstraintViolationError;
use VampireEnergy\Ocpp\Messages\Call;
use VampireEnergy\Ocpp\Messages\CallError;
use VampireEnergy\Ocpp\Messages\CallResult;
use VampireEnergy\Ocpp\Messages\MessageTypeId;
use VampireEnergy\Ocpp\Support\Frame;

/**
 * @phpstan-type SchemaError array{property?: string, message?: string, constraint?: array{name?: string}}
 */
class JsonSchemaValidator
{
    /**
     * Check a message against OCPP, and throw if it breaks it: a message object, or a received
     * message decoded with json_decode($text, true), e.g. [2, "19223201", "BootNotification", {...}].
     *
     * @param  Call|CallResult|CallError|array<mixed>  $message
     * @param  string|null  $action  For a received CALLRESULT [3, UniqueId, payload], which does not
     *                               name its action: the action of the Call it answers.
     *
     * @throws InvalidMessageException The message breaks OCPP; its $error is the CallError to answer with.
     * @throws InvalidArgumentException See check().
     */
    public static function validate(Call|CallResult|CallError|array $message, Version $version, ?string $action = null): void
    {
        $error = self::check($message, $version, $action);

        if ($error instanceof CallError) {
            throw new InvalidMessageException($error);
        }
    }

    /**
     * Check a message against OCPP, like validate(), and return the CallError to answer it with,
     * or null if it is valid:
     * - FormatViolation: a malformed message, e.g. no UniqueId, or a value outside the schema,
     *   e.g. an unknown enum value or an invalid date-time,
     * - NotImplemented: a CALL or SEND whose action the version does not have,
     * - TypeConstraintViolation: a value of the wrong type, or a string that is too long,
     * - ProtocolError: a missing required field (or a CallError without an error code).
     *
     * @param  Call|CallResult|CallError|array<mixed>  $message
     * @param  string|null  $action  For a received CALLRESULT [3, UniqueId, payload]: the action of the Call it answers.
     *
     * @throws InvalidArgumentException A received CALLRESULT without $action, or with an action the
     *                                  version has no schema for; or a message object the version
     *                                  has no schema for.
     */
    public static function check(Call|CallResult|CallError|array $message, Version $version, ?string $action = null): ?CallError
    {
        if ($message instanceof CallError) {
            return self::checkCallError($message);
        }

        if (is_array($message)) {
            try {
                return self::checkReceived($message, $version, $action);
            } catch (InvalidMessageException $exception) {
                return $exception->error;
            }
        }

        $schema = new JsonSchemaRegistry()->getSchema($message, $version);

        return self::checkPayload($message->getPayload(), $schema, $message->getUniqueId());
    }

    /**
     * @param  array<mixed>  $message
     *
     * @throws InvalidMessageException
     */
    private static function checkReceived(array $message, Version $version, ?string $action): ?CallError
    {
        $type = MessageTypeId::tryFromInt($message[0] ?? null);
        if ($type === MessageTypeId::CallError || $type === MessageTypeId::CallResultError) {
            return self::checkCallError(CallError::fromArray($message));
        }

        $frame = Frame::read($message, [MessageTypeId::Call, MessageTypeId::CallResult, MessageTypeId::Send]);
        $registry = new JsonSchemaRegistry();

        if ($frame->type === MessageTypeId::CallResult) {
            if ($action === null) {
                throw new InvalidArgumentException('A CALLRESULT does not name its action: pass the action of the Call it answers');
            }

            $schema = $registry->findSchema($action, 'CallResults', $version)
                ?? throw new InvalidArgumentException("{$version->value} has no CallResult for the action {$action}");
        } else {
            $schema = $registry->findSchema($frame->action, $frame->type === MessageTypeId::Send ? 'Sends' : 'Calls', $version)
                ?? throw new InvalidMessageException(new NotImplementedError(
                    $frame->uniqueId,
                    errorDetails: ["The action {$frame->action} is not a {$frame->type->name} of {$version->value}"],
                ));
        }

        return self::checkPayload($frame->payload, $schema, $frame->uniqueId);
    }

    /**
     * @param  array<mixed>  $schema
     */
    private static function checkPayload(mixed $payload, array $schema, string $uniqueId): ?CallError
    {
        $validator = self::validatePayload(self::normalizePayload($payload, $schema), $schema);

        if ($validator->isValid()) {
            return null;
        }

        // The error arrays built by justinrainbow/json-schema; only the first one is reported.
        /** @var list<SchemaError> $errors */
        $errors = $validator->getErrors();

        return self::createCallErrorFromValidationError($errors[0] ?? [], $uniqueId);
    }

    /**
     * @param  array<mixed>  $schema
     */
    private static function validatePayload(mixed $payload, array $schema): Validator
    {
        if (self::containsUnsupportedSchemaId($schema)) {
            $schema = self::normalizeUnsupportedSchemaIds($schema);
        }

        $schemaId = self::getSchemaId($schema) ?? SchemaStorage::INTERNAL_PROVIDED_SCHEMA_URI;
        $schemaStorage = new SchemaStorage();
        $schemaStorage->addSchema($schemaId, BaseConstraint::arrayToObjectRecursive($schema));

        $validator = new Validator(new Factory($schemaStorage));
        $validator->validate($payload, $schemaStorage->getSchema($schemaId));

        return $validator;
    }

    /**
     * @param  SchemaError  $error
     */
    private static function createCallErrorFromValidationError(array $error, string $uniqueId): CallError
    {
        $constraint = $error['constraint']['name'] ?? null;
        $errorDetails = self::formatValidationErrorDetails($error, $constraint);

        return match ($constraint) {
            ConstraintError::TYPE, ConstraintError::LENGTH_MAX => new TypeConstraintViolationError($uniqueId, null, null, [$errorDetails]),
            ConstraintError::REQUIRED => new ProtocolError($uniqueId, null, null, [$errorDetails]),
            // Including ConstraintError::ADDITIONAL_PROPERTIES (an undefined property).
            default => new FormatViolationError($uniqueId, null, null, [$errorDetails]),
        };
    }

    /**
     * @param  SchemaError  $error
     */
    private static function formatValidationErrorDetails(array $error, ?string $constraint): string
    {
        $message = $error['message'] ?? 'Unknown schema validation error';
        $name = $error['property'] ?? '';

        // These messages already name the property (type and length messages do not).
        $namesProperty = [ConstraintError::ADDITIONAL_PROPERTIES, ConstraintError::REQUIRED];

        if ($name === '' || in_array($constraint, $namesProperty, true)) {
            return $message;
        }

        return "Payload {$name} is not valid: ".$message;
    }

    /**
     * Convert a payload to what json-schema validates (objects as stdClass, enums as their
     * values), following the schema so that empty JSON objects stay objects.
     *
     * @param  array<mixed>  $schema
     * @param  array<mixed>|null  $rootSchema
     */
    private static function normalizePayload(mixed $payload, array $schema, ?array $rootSchema = null): mixed
    {
        // Enum-typed properties (e.g. BootReason::PowerUp) serialize to their backing value.
        if ($payload instanceof BackedEnum) {
            return $payload->value;
        }

        // Datatypes serialize to their set properties (nulls omitted), as they go on the wire.
        if ($payload instanceof JsonSerializable) {
            $payload = $payload->jsonSerialize();
        }

        // Objects (message payloads, stdClass, datatypes) are normalized like decoded arrays
        // so nested arrays inside them are converted according to the schema too.
        if (is_object($payload)) {
            $payload = get_object_vars($payload);
        }

        if (! is_array($payload)) {
            return $payload;
        }

        $rootSchema ??= $schema;
        $schema = self::resolveSchema($schema, $rootSchema);

        if (($schema['type'] ?? null) === 'array') {
            $itemSchema = is_array($schema['items'] ?? null) ? $schema['items'] : [];

            return array_map(
                static fn (mixed $item): mixed => self::normalizePayload($item, $itemSchema, $rootSchema),
                $payload,
            );
        }

        $properties = is_array($schema['properties'] ?? null) ? $schema['properties'] : [];
        $normalizedPayload = [];

        foreach ($payload as $key => $value) {
            $propertySchema = is_array($properties[$key] ?? null) ? $properties[$key] : [];
            $normalizedPayload[$key] = self::normalizePayload($value, $propertySchema, $rootSchema);
        }

        return (object) $normalizedPayload;
    }

    /**
     * @param  array<mixed>  $schema
     */
    private static function getSchemaId(array $schema): ?string
    {
        $schemaId = $schema['$id'] ?? $schema['id'] ?? null;

        return is_string($schemaId) ? $schemaId : null;
    }

    /**
     * @param  array<mixed>  $schema
     */
    private static function containsUnsupportedSchemaId(array $schema): bool
    {
        if (isset($schema['$id']) && is_string($schema['$id']) && str_starts_with($schema['$id'], 'urn:OCPP:')) {
            return true;
        }

        return array_any($schema, static fn (mixed $value): bool => is_array($value) && self::containsUnsupportedSchemaId($value));
    }

    /**
     * @param  array<mixed>  $schema
     * @return array<mixed>
     */
    private static function normalizeUnsupportedSchemaIds(array $schema): array
    {
        if (isset($schema['$id']) && is_string($schema['$id']) && str_starts_with($schema['$id'], 'urn:OCPP:')) {
            $schema['$id'] = self::normalizeSchemaId($schema['$id']);
        }

        foreach ($schema as $key => $value) {
            if (is_array($value)) {
                $schema[$key] = self::normalizeUnsupportedSchemaIds($value);
            }
        }

        return $schema;
    }

    private static function normalizeSchemaId(string $schemaId): string
    {
        $normalizedId = substr($schemaId, strlen('urn:OCPP:'));

        return 'ocpp://'.str_replace(':', '/', $normalizedId);
    }

    /**
     * @param  array<mixed>  $schema
     * @param  array<mixed>  $rootSchema
     * @return array<mixed>
     */
    private static function resolveSchema(array $schema, array $rootSchema): array
    {
        $reference = $schema['$ref'] ?? null;

        return is_string($reference) ? self::resolveSchemaReference($reference, $rootSchema) : $schema;
    }

    /**
     * Resolve a local reference such as "#/definitions/IdTokenType", the only kind the OCPP
     * schemas use. A reference that does not resolve gives an empty schema.
     *
     * @param  array<mixed>  $rootSchema
     * @return array<mixed>
     */
    private static function resolveSchemaReference(string $reference, array $rootSchema): array
    {
        $current = $rootSchema;

        foreach (explode('/', substr($reference, 2)) as $segment) {
            $current = is_array($current) ? ($current[str_replace(['~1', '~0'], ['/', '~'], $segment)] ?? null) : null;
        }

        return is_array($current) ? $current : [];
    }

    /**
     * A CallError has no JSON schema; it needs a non-empty error code (its description and
     * details are typed properties).
     */
    private static function checkCallError(CallError $callError): ?CallError
    {
        if (isset($callError->errorCode) && $callError->errorCode !== '') {
            return null;
        }

        return new ProtocolError(
            $callError->uniqueId,
            errorDetails: ['The property errorCode is required and must be a non-empty string'],
        );
    }
}
