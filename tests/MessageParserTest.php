<?php

declare(strict_types=1);

use PHPUnit\Framework\TestCase;
use VampireEnergy\Ocpp\Exceptions\FormatViolationError;
use VampireEnergy\Ocpp\Exceptions\InternalError;
use VampireEnergy\Ocpp\Exceptions\NotImplementedError;
use VampireEnergy\Ocpp\Exceptions\ProtocolError;
use VampireEnergy\Ocpp\Exceptions\TypeConstraintViolationError;
use VampireEnergy\Ocpp\InvalidMessageException;
use VampireEnergy\Ocpp\MessageParser;
use VampireEnergy\Ocpp\Messages\CallError;
use VampireEnergy\Ocpp\V16\CallResults\Heartbeat as HeartbeatResult;
use VampireEnergy\Ocpp\V16\Calls\BootNotification;
use VampireEnergy\Ocpp\V16\Calls\StatusNotification;
use VampireEnergy\Ocpp\V16\Enums\ChargePointStatus;
use VampireEnergy\Ocpp\V21\Calls\NotifyPeriodicEventStream;
use VampireEnergy\Ocpp\Version;

/**
 * MessageParser::parse() checks a received message against OCPP before creating its object:
 * an invalid message never becomes an object, and is reported with the CallError to answer it.
 */
final class MessageParserTest extends TestCase
{
    public function test_a_call_becomes_the_class_of_its_action(): void
    {
        $call = MessageParser::parse([2, 'u1', 'StatusNotification', ['connectorId' => 1, 'errorCode' => 'NoError', 'status' => 'Available']], Version::V16);

        self::assertInstanceOf(StatusNotification::class, $call);
        self::assertSame('u1', $call->getUniqueId());
        self::assertSame(ChargePointStatus::Available, $call->status);
    }

    public function test_a_call_result_becomes_the_class_of_the_action_it_answers(): void
    {
        $result = MessageParser::parse([3, 'u1', ['currentTime' => '2026-01-01T00:00:00Z']], Version::V16, 'Heartbeat');

        self::assertInstanceOf(HeartbeatResult::class, $result);
        self::assertSame('2026-01-01T00:00:00Z', $result->currentTime);
    }

    public function test_a_send_becomes_the_class_of_its_action(): void
    {
        $send = MessageParser::parse([6, 'u1', 'NotifyPeriodicEventStream', ['id' => 1, 'pending' => 0, 'basetime' => '2026-01-01T00:00:00Z', 'data' => [['t' => 1, 'v' => 'x']]]], Version::V21);

        self::assertInstanceOf(NotifyPeriodicEventStream::class, $send);
    }

    public function test_a_call_error_becomes_the_class_of_its_code(): void
    {
        $error = MessageParser::parse([4, 'u1', 'InternalError', 'Oops', []], Version::V16);

        self::assertInstanceOf(InternalError::class, $error);
        self::assertSame('Oops', $error->errorDescription);
    }

    public function test_a_value_of_the_wrong_type_is_a_type_constraint_violation(): void
    {
        $error = $this->rejected([2, 'u1', 'StatusNotification', ['connectorId' => '1', 'errorCode' => 'NoError', 'status' => 'Available']], Version::V16);

        self::assertInstanceOf(TypeConstraintViolationError::class, $error);
        self::assertSame('u1', $error->getUniqueId());
    }

    public function test_a_missing_required_field_is_a_protocol_error(): void
    {
        $error = $this->rejected([2, 'u1', 'BootNotification', ['chargePointVendor' => 'Acme']], Version::V16);

        self::assertInstanceOf(ProtocolError::class, $error);
        self::assertSame(['The property chargePointModel is required'], $error->errorDetails);
    }

    /**
     * The schema also checks what the PHP types cannot, such as date-time formats.
     */
    public function test_a_value_outside_the_schema_is_a_format_violation(): void
    {
        $error = $this->rejected([3, 'u1', ['currentTime' => 'yesterday']], Version::V16, 'Heartbeat');

        self::assertInstanceOf(FormatViolationError::class, $error);
    }

    public function test_an_unknown_action_is_not_implemented(): void
    {
        $error = $this->rejected([2, 'u1', 'Teleport', []], Version::V16);

        self::assertInstanceOf(NotImplementedError::class, $error);
        self::assertSame('[4,"u1","NotImplemented","Requested Action is not known by receiver",{"0":"The action Teleport is not a Call of ocpp1.6"}]', json_encode($error->toArray()));
    }

    public function test_a_malformed_message_is_a_format_violation(): void
    {
        $error = $this->rejected(['BootNotification'], Version::V16);

        self::assertInstanceOf(FormatViolationError::class, $error);
        self::assertSame('', $error->getUniqueId());
    }

    public function test_a_call_result_needs_the_action_of_its_call(): void
    {
        $this->expectException(InvalidArgumentException::class);

        MessageParser::parse([3, 'u1', []], Version::V16);
    }

    public function test_a_valid_message_is_complete(): void
    {
        $call = MessageParser::parse([2, 'u1', 'BootNotification', ['chargePointVendor' => 'Acme', 'chargePointModel' => 'X1']], Version::V16);

        self::assertInstanceOf(BootNotification::class, $call);
        self::assertSame('X1', $call->chargePointModel);
    }

    /**
     * @param  array<mixed>  $message
     */
    private function rejected(array $message, Version $version, ?string $action = null): CallError
    {
        try {
            MessageParser::parse($message, $version, $action);
        } catch (InvalidMessageException $invalidMessageException) {
            return $invalidMessageException->error;
        }

        self::fail('The message must be rejected');
    }
}
