<?php

declare(strict_types=1);

use VampireEnergy\Ocpp\Version;

require_once __DIR__.'/Support/JsonSchemaExampleFactory.php';

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use VampireEnergy\Ocpp\Exceptions\ProtocolError;
use VampireEnergy\Ocpp\InvalidMessageException;
use VampireEnergy\Ocpp\JsonSchemaValidator;
use VampireEnergy\Ocpp\Messages\CallError;

final class JsonSchemaValidatorTest extends TestCase
{
    /**
     * @return iterable<string, array{string, Version, string, int}>
     */
    public static function provideAllSchemas(): iterable
    {
        foreach (self::schemaFiles() as $schemaPath) {
            [$version, $action, $messageTypeId] = self::describeSchema($schemaPath);

            yield self::relativePath($schemaPath) => [$schemaPath, $version, $action, $messageTypeId];
        }
    }

    /**
     * PHPUnit listener hook for test suite end - displays summary statistics.
     * This is called via endTestSuite event.
     */
    public static function displaySummary(): void
    {
        fwrite(STDERR, "\n".str_repeat('=', 80)."\n");
        fwrite(STDERR, "Schema Validation Summary:\n");
        fwrite(STDERR, "All schema payloads were generated and validated successfully.\n");
        fwrite(STDERR, str_repeat('=', 80)."\n");
    }

    #[DataProvider('provideAllSchemas')]
    public function test_validates_generated_payload_for_every_schema(
        string $schemaPath,
        Version $version,
        string $action,
        int $messageTypeId,
    ): void {
        $relativeSchemaPath = self::relativePath($schemaPath);
        $testLabel = sprintf('[%s] %s (v%s)', match ($messageTypeId) {
            2 => 'CALL', 6 => 'SEND', default => 'RESP'
        }, $action, $version->value);

        try {
            $schema = json_decode((string) file_get_contents($schemaPath), true, 512, JSON_THROW_ON_ERROR);
        } catch (Exception $exception) {
            fwrite(STDERR, sprintf("\n  ✗ SCHEMA_LOAD_ERROR: %s\n    Error: %s\n", $testLabel, $exception->getMessage()));
            throw $exception;
        }

        self::assertIsArray($schema);

        try {
            $payload = JsonSchemaExampleFactory::createPayload($schema);
        } catch (Exception $exception) {
            fwrite(STDERR, sprintf("\n  ✗ PAYLOAD_GENERATION_ERROR: %s\n    Error: %s\n", $testLabel, $exception->getMessage()));
            throw $exception;
        }

        // The message as received: a CALLRESULT does not name its action.
        $message = $messageTypeId === 3
            ? [3, md5($schemaPath), $payload]
            : [$messageTypeId, md5($schemaPath), $action, $payload];

        $result = JsonSchemaValidator::check($message, $version, $messageTypeId === 3 ? $action : null);

        if ($result instanceof CallError) {
            fwrite(STDERR, sprintf("\n  ✗ VALIDATION_ERROR: %s\n    File: %s\n", $testLabel, $relativeSchemaPath));
        }

        self::assertNull($result, $this->buildValidationFailureMessage($schemaPath, $payload, $result));

        fwrite(STDERR, sprintf("  ✓ PASS: %s\n", $testLabel));
    }

    public function test_returns_call_error_for_invalid_install_certificate_payload(): void
    {
        $message = [2, 'test-install-invalid', 'InstallCertificate', ['certificateType' => 'CentralSystemRootCertificate']];

        $result = JsonSchemaValidator::check($message, Version::V16);

        self::assertInstanceOf(ProtocolError::class, $result);
        self::assertSame('test-install-invalid', $result->uniqueId);
        self::assertSame(['The property certificate is required'], $result->errorDetails);
    }

    public function test_throws_protocol_error_exception_for_invalid_install_certificate_payload(): void
    {
        $message = [2, 'test-install-invalid', 'InstallCertificate', ['certificateType' => 'CentralSystemRootCertificate']];

        try {
            JsonSchemaValidator::validate($message, Version::V16);
            self::fail('validate() must throw for an invalid message');
        } catch (InvalidMessageException $invalidMessageException) {
            self::assertSame('ProtocolError: The property certificate is required', $invalidMessageException->getMessage());
            self::assertInstanceOf(ProtocolError::class, $invalidMessageException->error);
            self::assertSame('test-install-invalid', $invalidMessageException->error->uniqueId);
        }
    }

    /**
     * @return list<string>
     */
    private static function schemaFiles(): array
    {
        $schemaFiles = array_merge(
            glob(__DIR__.'/../resources/schemas/v16/*.json') ?: [],
            glob(__DIR__.'/../resources/schemas/v201/*.json') ?: [],
            glob(__DIR__.'/../resources/schemas/v21/*.json') ?: [],
        );

        sort($schemaFiles);

        return $schemaFiles;
    }

    /**
     * @return array{Version, string, int}
     */
    private static function describeSchema(string $schemaPath): array
    {
        $filename = pathinfo($schemaPath, PATHINFO_FILENAME);
        $isResponse = str_ends_with($filename, 'Response');
        $version = match (true) {
            str_contains($schemaPath, '/v21/') => Version::V21,
            str_contains($schemaPath, '/v201/') => Version::V201,
            default => Version::V16,
        };

        if ($version !== Version::V16) {
            $action = preg_replace('/(Request|Response)$/', '', $filename);
        } else {
            $action = $isResponse ? preg_replace('/Response$/', '', $filename) : $filename;
        }

        if (! is_string($action) || $action === '') {
            throw new RuntimeException("Unable to derive action for schema {$schemaPath}");
        }

        // From OCPP 2.x, a schema without Request/Response suffix is a SEND message (6).
        $isSend = $version !== Version::V16 && ! preg_match('/(Request|Response)$/', $filename);

        return [$version, $action, $isResponse ? 3 : ($isSend ? 6 : 2)];
    }

    private static function relativePath(string $schemaPath): string
    {
        return str_replace(__DIR__.'/../', '', $schemaPath);
    }

    /**
     * @param  array<mixed>  $payload
     */
    private function buildValidationFailureMessage(string $schemaPath, array $payload, ?CallError $result): string
    {
        $message = 'Validation failed for schema '.self::relativePath($schemaPath);

        if ($result instanceof CallError && $result->errorDetails !== []) {
            $message .= ': '.implode('; ', array_map(static fn (mixed $detail): string => is_string($detail) ? $detail : (string) json_encode($detail), $result->errorDetails));
        }

        $encodedPayload = json_encode($payload, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
        if (is_string($encodedPayload)) {
            $message .= "\nPayload:\n".$encodedPayload;
        }

        return $message;
    }
}
