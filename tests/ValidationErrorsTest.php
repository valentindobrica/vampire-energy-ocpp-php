<?php

declare(strict_types=1);

use PHPUnit\Framework\TestCase;
use VampireEnergy\Ocpp\Exceptions\FormatViolationError;
use VampireEnergy\Ocpp\Exceptions\NotImplementedError;
use VampireEnergy\Ocpp\Exceptions\ProtocolError;
use VampireEnergy\Ocpp\Exceptions\TypeConstraintViolationError;
use VampireEnergy\Ocpp\Exceptions\ValidationError;
use VampireEnergy\Ocpp\InvalidMessageException;
use VampireEnergy\Ocpp\JsonSchemaValidator;
use VampireEnergy\Ocpp\Messages\CallError;
use VampireEnergy\Ocpp\Version;

/**
 * The CallError returned for each kind of violation, by check() and in the exception of validate().
 */
final class ValidationErrorsTest extends TestCase
{
    public function test_a_wrong_type_is_a_type_constraint_violation(): void
    {
        $error = $this->validateStatusNotification(['connectorId' => 'one', 'errorCode' => 'NoError', 'status' => 'Available']);

        self::assertInstanceOf(TypeConstraintViolationError::class, $error);
        self::assertSame('u1', $error->getUniqueId());
    }

    public function test_an_unknown_property_is_a_format_violation(): void
    {
        $error = $this->validateStatusNotification(['connectorId' => 1, 'errorCode' => 'NoError', 'status' => 'Available', 'bogus' => true]);

        self::assertInstanceOf(FormatViolationError::class, $error);
        self::assertSame(['The property bogus is not defined and the definition does not allow additional properties'], $error->errorDetails);
    }

    public function test_an_unknown_nested_property_is_a_format_violation(): void
    {
        $error = JsonSchemaValidator::check(
            [2, 'u1', 'BootNotification', [
                'reason' => 'PowerUp',
                'chargingStation' => ['model' => 'M', 'vendorName' => 'V', 'bogus' => true],
            ]],
            Version::V21,
        );

        self::assertInstanceOf(FormatViolationError::class, $error);
        self::assertSame(['The property bogus is not defined and the definition does not allow additional properties'], $error->errorDetails);
    }

    public function test_other_violations_name_the_property(): void
    {
        $error = $this->validateStatusNotification(['connectorId' => 1, 'errorCode' => 'NoError', 'status' => 'Bogus']);

        self::assertInstanceOf(FormatViolationError::class, $error);
        self::assertIsString($error->errorDetails[0] ?? null);
        self::assertStringStartsWith('Payload status is not valid: ', $error->errorDetails[0]);
    }

    public function test_a_call_error_without_error_code_is_a_protocol_error(): void
    {
        // ValidationError has no default error code; validating it used to throw an Error.
        $error = JsonSchemaValidator::check(new ValidationError('id'), Version::V16);

        self::assertInstanceOf(ProtocolError::class, $error);
        self::assertSame(['The property errorCode is required and must be a non-empty string'], $error->errorDetails);
    }

    public function test_a_string_too_long_names_the_property(): void
    {
        $error = JsonSchemaValidator::check([2, 'u1', 'BootNotification', ['chargePointVendor' => str_repeat('x', 21), 'chargePointModel' => 'M']], Version::V16);

        self::assertInstanceOf(TypeConstraintViolationError::class, $error);
        self::assertSame(['Payload chargePointVendor is not valid: Must be at most 20 characters long'], $error->errorDetails);
    }

    public function test_a_wrong_type_in_a_list_names_its_path(): void
    {
        $error = JsonSchemaValidator::check([2, 'u1', 'MeterValues', ['connectorId' => 1, 'meterValue' => [['timestamp' => '2026-01-01T00:00:00Z', 'sampledValue' => [['value' => 5]]]]]], Version::V16);

        self::assertInstanceOf(TypeConstraintViolationError::class, $error);
        self::assertSame(['Payload meterValue[0].sampledValue[0].value is not valid: Integer value found, but a string is required'], $error->errorDetails);
    }

    public function test_a_missing_required_property_is_a_protocol_error(): void
    {
        $error = $this->validateStatusNotification(['connectorId' => 1, 'errorCode' => 'NoError']);

        self::assertInstanceOf(ProtocolError::class, $error);
        self::assertSame(['The property status is required'], $error->errorDetails);
    }

    public function test_an_unknown_action_is_not_implemented(): void
    {
        $error = JsonSchemaValidator::check([2, 'u1', 'Bogus', []], Version::V16);

        self::assertInstanceOf(NotImplementedError::class, $error);
        self::assertSame('u1', $error->getUniqueId());
        self::assertSame(['The action Bogus is not a Call of ocpp1.6'], $error->errorDetails);
    }

    public function test_a_malformed_message_is_a_format_violation(): void
    {
        $error = JsonSchemaValidator::check([7, 'u1', 'Heartbeat', []], Version::V16);

        self::assertInstanceOf(FormatViolationError::class, $error);
        self::assertSame(['The message type must be 2 (Call), 3 (CallResult) or 6 (Send), 7 given'], $error->errorDetails);
    }

    public function test_a_call_result_is_checked_against_the_schema_of_its_action(): void
    {
        self::assertNull(JsonSchemaValidator::check([3, 'u1', ['currentTime' => '2026-01-01T00:00:00Z']], Version::V16, 'Heartbeat'));
        self::assertInstanceOf(ProtocolError::class, JsonSchemaValidator::check([3, 'u1', []], Version::V16, 'Heartbeat'));
    }

    public function test_a_call_result_needs_the_action_of_its_call(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessageIs('A CALLRESULT does not name its action: pass the action of the Call it answers');

        JsonSchemaValidator::check([3, 'u1', []], Version::V16);
    }

    public function test_a_call_result_needs_an_action_with_a_call_result(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessageIs('ocpp1.6 has no CallResult for the action Bogus');

        JsonSchemaValidator::check([3, 'u1', []], Version::V16, 'Bogus');
    }

    public function test_validate_throws_with_the_call_error(): void
    {
        try {
            JsonSchemaValidator::validate([2, 'u1', 'StatusNotification', ['connectorId' => 'one', 'errorCode' => 'NoError', 'status' => 'Available']], Version::V16);
            self::fail('validate() must throw for an invalid message');
        } catch (InvalidMessageException $invalidMessageException) {
            self::assertInstanceOf(TypeConstraintViolationError::class, $invalidMessageException->error);
            self::assertSame('u1', $invalidMessageException->error->getUniqueId());
            self::assertSame('TypeConstraintViolation: Payload connectorId is not valid: String value found, but an integer is required', $invalidMessageException->getMessage());
        }
    }

    public function test_validate_accepts_a_valid_message(): void
    {
        $this->expectNotToPerformAssertions();

        JsonSchemaValidator::validate([2, 'u1', 'Heartbeat', []], Version::V16);
    }

    /**
     * @param  array<string, mixed>  $payload
     */
    private function validateStatusNotification(array $payload): CallError
    {
        $result = JsonSchemaValidator::check([2, 'u1', 'StatusNotification', $payload], Version::V16);

        self::assertInstanceOf(CallError::class, $result);

        return $result;
    }
}
