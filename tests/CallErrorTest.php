<?php

declare(strict_types=1);

use PHPUnit\Framework\TestCase;
use VampireEnergy\Ocpp\Exceptions\FormationViolationError;
use VampireEnergy\Ocpp\Exceptions\FormatViolationError;
use VampireEnergy\Ocpp\Exceptions\GenericError;
use VampireEnergy\Ocpp\Exceptions\InternalError;
use VampireEnergy\Ocpp\Exceptions\NotImplementedError;
use VampireEnergy\Ocpp\Exceptions\NotSupportedError;
use VampireEnergy\Ocpp\Exceptions\OccurenceConstraintViolationError;
use VampireEnergy\Ocpp\Exceptions\OccurrenceConstraintViolationError;
use VampireEnergy\Ocpp\Exceptions\PropertyConstraintViolationError;
use VampireEnergy\Ocpp\Exceptions\ProtocolError;
use VampireEnergy\Ocpp\Exceptions\SecurityError;
use VampireEnergy\Ocpp\Exceptions\TypeConstraintViolationError;
use VampireEnergy\Ocpp\Exceptions\UnknownCallErrorCodeError;
use VampireEnergy\Ocpp\InvalidMessageException;
use VampireEnergy\Ocpp\JsonSchemaValidator;
use VampireEnergy\Ocpp\MessageParser;
use VampireEnergy\Ocpp\Messages\CallError;
use VampireEnergy\Ocpp\Version;

final class CallErrorTest extends TestCase
{
    /**
     * Exact payload from a real MicroOcpp charger that doesn't implement ExtendedTriggerMessage.
     * [4, "6961263434", "NotImplemented", "", []]
     */
    public function test_from_array_parses_not_implemented_error(): void
    {
        $message = [4, '6961263434', 'NotImplemented', '', []];

        $callError = CallError::fromArray($message);

        $this->assertInstanceOf(NotImplementedError::class, $callError);
        $this->assertSame('6961263434', $callError->uniqueId);
        $this->assertSame(4, $callError->messageTypeID);
        $this->assertSame('NotImplemented', $callError->errorCode);
        $this->assertSame('', $callError->errorDescription);
        $this->assertSame([], $callError->errorDetails);
    }

    public function test_from_array_parses_not_implemented_with_default_description(): void
    {
        // When constructed via constructor, the default description is set by the class
        $error = new NotImplementedError('test-id');
        $this->assertSame('Requested Action is not known by receiver', $error->errorDescription);
    }

    public function test_from_array_parses_not_supported_error(): void
    {
        $message = [4, 'test-id', 'NotSupported', 'Unknown action', []];

        $callError = CallError::fromArray($message);

        $this->assertInstanceOf(NotSupportedError::class, $callError);
        $this->assertSame('NotSupported', $callError->errorCode);
        $this->assertSame('Unknown action', $callError->errorDescription);
    }

    public function test_from_array_parses_internal_error(): void
    {
        $message = [4, 'test-id', 'InternalError', 'Something went wrong', []];

        $callError = CallError::fromArray($message);

        $this->assertInstanceOf(InternalError::class, $callError);
        $this->assertSame('InternalError', $callError->errorCode);
        $this->assertSame('Something went wrong', $callError->errorDescription);
    }

    public function test_from_array_parses_protocol_error(): void
    {
        $message = [4, 'test-id', 'ProtocolError', 'Incomplete payload', []];

        $callError = CallError::fromArray($message);

        $this->assertInstanceOf(ProtocolError::class, $callError);
        $this->assertSame('ProtocolError', $callError->errorCode);
    }

    public function test_from_array_parses_security_error(): void
    {
        $message = [4, 'test-id', 'SecurityError', 'Security issue', []];

        $callError = CallError::fromArray($message);

        $this->assertInstanceOf(SecurityError::class, $callError);
        $this->assertSame('SecurityError', $callError->errorCode);
    }

    public function test_from_array_parses_format_violation_error(): void
    {
        $message = [4, 'test-id', 'FormatViolation', 'Bad payload', []];

        $callError = CallError::fromArray($message);

        $this->assertInstanceOf(FormatViolationError::class, $callError);
        $this->assertSame('FormatViolation', $callError->errorCode);
    }

    public function test_from_array_parses_formation_violation_error(): void
    {
        $message = [4, 'test-id', 'FormationViolation', 'Bad payload (OCPP 1.6 errata)', []];

        $callError = CallError::fromArray($message);

        $this->assertInstanceOf(FormationViolationError::class, $callError);
        $this->assertSame('FormationViolation', $callError->errorCode);
    }

    public function test_from_array_parses_generic_error(): void
    {
        $message = [4, 'test-id', 'GenericError', 'Something happened', []];

        $callError = CallError::fromArray($message);

        $this->assertInstanceOf(GenericError::class, $callError);
        $this->assertSame('GenericError', $callError->errorCode);
    }

    public function test_from_array_parses_type_constraint_violation_error(): void
    {
        $message = [4, 'test-id', 'TypeConstraintViolation', 'Data type mismatch', []];

        $callError = CallError::fromArray($message);

        $this->assertInstanceOf(TypeConstraintViolationError::class, $callError);
        $this->assertSame('TypeConstraintViolation', $callError->errorCode);
    }

    public function test_from_array_parses_occurrence_constraint_violation_error(): void
    {
        $message = [4, 'test-id', 'OccurrenceConstraintViolation', 'Occurrence constraint violated', []];

        $callError = CallError::fromArray($message);

        $this->assertInstanceOf(OccurrenceConstraintViolationError::class, $callError);
        $this->assertSame('OccurrenceConstraintViolation', $callError->errorCode);
    }

    public function test_from_array_parses_occurence_constraint_violation_error(): void
    {
        $message = [4, 'test-id', 'OccurenceConstraintViolation', 'Occurence constraint violated', []];

        $callError = CallError::fromArray($message);

        $this->assertInstanceOf(OccurenceConstraintViolationError::class, $callError);
        $this->assertSame('OccurenceConstraintViolation', $callError->errorCode);
    }

    public function test_from_array_parses_property_constraint_violation_error(): void
    {
        $message = [4, 'test-id', 'PropertyConstraintViolation', 'Property constraint violated', []];

        $callError = CallError::fromArray($message);

        $this->assertInstanceOf(PropertyConstraintViolationError::class, $callError);
        $this->assertSame('PropertyConstraintViolation', $callError->errorCode);
    }

    public function test_from_array_parses_unknown_error_code(): void
    {
        // For error codes not in the spec, returns UnknownCallErrorCodeError
        $message = [4, 'test-id', 'SomeCustomError', 'Custom error description', ['detail' => 'extra']];

        $callError = CallError::fromArray($message);

        $this->assertInstanceOf(UnknownCallErrorCodeError::class, $callError);
        $this->assertSame('SomeCustomError', $callError->errorCode);
        $this->assertSame('Custom error description', $callError->errorDescription);
        $this->assertSame(['detail' => 'extra'], $callError->errorDetails);
    }

    public function test_from_array_with_error_details(): void
    {
        $message = [4, 'test-id', 'NotImplemented', '', ['reason' => 'Not supported by this charger']];

        $callError = CallError::fromArray($message);

        $this->assertInstanceOf(NotImplementedError::class, $callError);
        $this->assertSame(['reason' => 'Not supported by this charger'], $callError->errorDetails);
    }

    public function test_from_array_throws_on_invalid_message_type(): void
    {
        $this->expectException(InvalidMessageException::class);
        $this->expectExceptionMessageIs('FormatViolation: The message type must be 4 (CallError) or 5 (CallResultError), 3 given');

        CallError::fromArray([3, 'test-id', ['status' => 'Accepted']]);
    }

    public function test_to_array_roundtrip_for_not_implemented(): void
    {
        $original = [4, '6961263434', 'NotImplemented', '', []];

        $callError = CallError::fromArray($original);
        $array = $callError->toArray();

        $this->assertSame(4, $array[0]);
        $this->assertSame('6961263434', $array[1]);
        $this->assertSame('NotImplemented', $array[2]);
        $this->assertSame('', $array[3]);
        // errorDetails is cast to (object) in toArray() for JSON encoding compatibility
        $this->assertInstanceOf(stdClass::class, $array[4]);
    }

    public function test_to_array_roundtrip_with_details(): void
    {
        $original = [4, 'test-id', 'GenericError', 'Error occurred', ['detail' => 'extra']];

        $callError = CallError::fromArray($original);
        $array = $callError->toArray();

        $this->assertSame(4, $array[0]);
        $this->assertSame('test-id', $array[1]);
        $this->assertSame('GenericError', $array[2]);
        $this->assertSame('Error occurred', $array[3]);
        $this->assertEquals((object) ['detail' => 'extra'], $array[4]);
    }

    public function test_validator_accepts_well_formed_call_error_objects(): void
    {
        $this->assertNull(JsonSchemaValidator::check(new NotImplementedError('test-id'), Version::V16));
    }

    public function test_validator_accepts_call_error_wire_format(): void
    {
        $this->assertNull(JsonSchemaValidator::check([4, 'test-id', 'NotImplemented', '', []], Version::V16));
    }

    public function test_validator_rejects_call_error_with_empty_error_code(): void
    {
        $error = new NotImplementedError('test-id');
        // Override the errorCode to be empty — simulates a malformed CallError
        $error->errorCode = '';

        $result = JsonSchemaValidator::check($error, Version::V16);

        $this->assertInstanceOf(ProtocolError::class, $result);
        $this->assertSame(['The property errorCode is required and must be a non-empty string'], $result->errorDetails);
    }

    public function test_validator_throws_on_malformed_call_error(): void
    {
        $error = new NotImplementedError('test-id');
        $error->errorCode = '';

        $this->expectException(InvalidMessageException::class);
        $this->expectExceptionMessageIs('ProtocolError: The property errorCode is required and must be a non-empty string');

        JsonSchemaValidator::validate($error, Version::V16);
    }

    public function test_validator_rejects_raw_array_type4_with_empty_error_code(): void
    {
        $result = JsonSchemaValidator::check([4, 'test-id', '', '', []], Version::V16);

        $this->assertInstanceOf(ProtocolError::class, $result);
        $this->assertSame(['The property errorCode is required and must be a non-empty string'], $result->errorDetails);
    }

    public function test_validator_rejects_raw_call_error_without_unique_id(): void
    {
        $result = JsonSchemaValidator::check([4], Version::V16);

        $this->assertInstanceOf(FormatViolationError::class, $result);
        $this->assertSame(['The message id must be a string, null given'], $result->errorDetails);
    }

    public function test_validator_accepts_unknown_error_codes(): void
    {
        // Unknown error codes should still be accepted — they map to UnknownCallErrorCodeError
        // and are structurally valid (non-empty errorCode string)
        $this->assertNull(JsonSchemaValidator::check([4, 'test-id', 'SomeCustomError', 'Custom message', []], Version::V16));
    }

    public function test_parser_handles_call_error(): void
    {
        $result = MessageParser::parse([4, '6961263434', 'NotImplemented', '', []], Version::V16);

        $this->assertInstanceOf(NotImplementedError::class, $result);
        $this->assertSame('NotImplemented', $result->errorCode);
    }

    public function test_property_constraint_violation_error_has_correct_error_code(): void
    {
        $error = new PropertyConstraintViolationError('test-id');

        $this->assertSame('PropertyConstraintViolation', $error->errorCode);
        $this->assertSame('Payload for Action is syntactically correct but at least one of the fields violates property constraints', $error->errorDescription);
    }
}
