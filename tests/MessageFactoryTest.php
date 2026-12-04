<?php

declare(strict_types=1);

use PHPUnit\Framework\TestCase;
use Ramsey\Uuid\Uuid;
use VampireEnergy\Ocpp\Exceptions\InternalError;
use VampireEnergy\Ocpp\Exceptions\NotImplementedError;
use VampireEnergy\Ocpp\InvalidMessageException;
use VampireEnergy\Ocpp\Messages\Call;
use VampireEnergy\Ocpp\Messages\CallError;
use VampireEnergy\Ocpp\Messages\CallResult;
use VampireEnergy\Ocpp\V16\CallResults\Heartbeat as HeartbeatResult;
use VampireEnergy\Ocpp\V16\Calls\Heartbeat;
use VampireEnergy\Ocpp\Version;

/**
 * Call::fromArray(), CallResult::fromArray() and CallError::fromArray() with malformed input
 * from the network: each problem is reported with an InvalidMessageException that names it, and
 * carries the CallError to answer with.
 */
final class MessageFactoryTest extends TestCase
{
    public function test_call_rejects_other_message_types(): void
    {
        $this->expectException(InvalidMessageException::class);
        $this->expectExceptionMessageIs('FormatViolation: The message type must be 2 (Call) or 6 (Send), 3 given');

        Call::fromArray([3, 'id', 'Heartbeat', []], Version::V16);
    }

    public function test_call_rejects_an_unknown_action(): void
    {
        $this->expectException(InvalidMessageException::class);
        $this->expectExceptionMessageIs('NotImplemented: The action Bogus is not a Call of ocpp1.6');

        Call::fromArray([2, 'id', 'Bogus', []], Version::V16);
    }

    public function test_call_on_a_message_class_only_accepts_that_action(): void
    {
        $this->expectException(UnexpectedValueException::class);
        $this->expectExceptionMessageIs('Expected a '.Heartbeat::class.', got the action BootNotification');

        Heartbeat::fromArray([2, 'id', 'BootNotification', ['chargePointModel' => 'M', 'chargePointVendor' => 'V']], Version::V16);
    }

    public function test_call_rejects_a_unique_id_that_is_not_a_string(): void
    {
        $this->expectException(InvalidMessageException::class);
        $this->expectExceptionMessageIs('FormatViolation: The message id must be a string, array given');

        Call::fromArray([2, ['id'], 'Heartbeat', []], Version::V16);
    }

    public function test_call_accepts_a_numeric_unique_id_as_a_string(): void
    {
        $call = Call::fromArray([2, 123, 'Heartbeat', []], Version::V16);

        self::assertSame('123', $call->getUniqueId());
    }

    public function test_call_rejects_a_payload_that_is_not_an_object(): void
    {
        $this->expectException(InvalidMessageException::class);
        $this->expectExceptionMessageIs('FormatViolation: The payload must be an object, string given');

        Call::fromArray([2, 'id', 'Heartbeat', 'x'], Version::V16);
    }

    public function test_call_rejects_a_missing_action(): void
    {
        $this->expectException(InvalidMessageException::class);
        $this->expectExceptionMessageIs('FormatViolation: The action must be a non-empty string, null given');

        Call::fromArray([2, 'id'], Version::V16);
    }

    public function test_call_rejects_a_send_action_sent_as_a_call(): void
    {
        $this->expectException(InvalidMessageException::class);
        $this->expectExceptionMessageIs('NotImplemented: The action NotifyPeriodicEventStream is not a Call of ocpp2.1');

        Call::fromArray([2, 'id', 'NotifyPeriodicEventStream', []], Version::V21);
    }

    public function test_call_errors_carry_the_unique_id_of_the_message(): void
    {
        try {
            Call::fromArray([2, 'abc', 'Bogus', []], Version::V16);
            self::fail('An unknown action must be rejected');
        } catch (InvalidMessageException $invalidMessageException) {
            self::assertInstanceOf(NotImplementedError::class, $invalidMessageException->error);
            self::assertSame(
                '[4,"abc","NotImplemented","Requested Action is not known by receiver",{"0":"The action Bogus is not a Call of ocpp1.6"}]',
                json_encode($invalidMessageException->error->toArray()),
            );
        }
    }

    public function test_call_without_payload_has_an_empty_payload(): void
    {
        $call = Call::fromArray([2, 'id', 'Heartbeat'], Version::V16);

        self::assertSame('[2,"id","Heartbeat",{}]', json_encode($call->toArray()));
    }

    public function test_new_calls_get_a_uuid_by_default(): void
    {
        self::assertTrue(Uuid::isValid(new Heartbeat()->getUniqueId()));
        self::assertTrue(Uuid::isValid(Heartbeat::fromPayload([])->getUniqueId()));
        self::assertNotSame(new Heartbeat()->getUniqueId(), new Heartbeat()->getUniqueId());
    }

    public function test_a_call_may_be_given_its_unique_id(): void
    {
        self::assertSame('id-1', new Heartbeat('id-1')->getUniqueId());
        self::assertSame('id-2', Heartbeat::fromPayload([], 'id-2')->getUniqueId());
    }

    public function test_call_result_rejects_other_message_types(): void
    {
        $this->expectException(InvalidMessageException::class);
        $this->expectExceptionMessageIs('FormatViolation: The message type must be 3 (CallResult), 2 given');

        CallResult::fromArray([2, 'id', 'Heartbeat', []], 'Heartbeat', Version::V16);
    }

    public function test_call_result_rejects_an_unknown_action(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessageIs('No '.CallResult::class.' for the action Bogus in ocpp1.6');

        CallResult::fromArray([3, 'id', []], 'Bogus', Version::V16);
    }

    public function test_call_result_rejects_a_missing_unique_id(): void
    {
        $this->expectException(InvalidMessageException::class);
        $this->expectExceptionMessageIs('FormatViolation: The message id must be a string, null given');

        CallResult::fromArray([3], 'Heartbeat', Version::V16);
    }

    public function test_call_result_rejects_a_payload_that_is_not_an_object(): void
    {
        $this->expectException(InvalidMessageException::class);
        $this->expectExceptionMessageIs('FormatViolation: The payload must be an object, bool given');

        CallResult::fromArray([3, 'id', true], 'Heartbeat', Version::V16);
    }

    public function test_call_result_from_array(): void
    {
        $result = HeartbeatResult::fromArray([3, 'id', ['currentTime' => '2026-01-01T00:00:00Z']], 'Heartbeat', Version::V16);

        self::assertSame('2026-01-01T00:00:00Z', $result->currentTime);
        self::assertSame('id', $result->getUniqueId());
    }

    public function test_call_error_rejects_a_missing_unique_id(): void
    {
        $this->expectException(InvalidMessageException::class);
        $this->expectExceptionMessageIs('FormatViolation: The message id must be a string, null given');

        CallError::fromArray([4, null, 'InternalError', '', []]);
    }

    public function test_call_error_on_an_error_class_only_accepts_its_error_code(): void
    {
        $this->expectException(UnexpectedValueException::class);
        $this->expectExceptionMessageIs('Expected a '.InternalError::class.', got the error code NotImplemented');

        InternalError::fromArray([4, 'id', 'NotImplemented', '', []]);
    }

    public function test_call_error_rejects_other_message_types(): void
    {
        $this->expectException(InvalidMessageException::class);
        $this->expectExceptionMessageIs('FormatViolation: The message type must be 4 (CallError) or 5 (CallResultError), 3 given');

        CallError::fromArray([3, 'id', []]);
    }

    public function test_call_error_on_an_error_class_with_its_error_code(): void
    {
        $error = InternalError::fromArray([4, 'id', 'InternalError', 'Oops', ['detail']]);

        self::assertSame(['detail'], $error->errorDetails);
    }

    public function test_call_error_can_be_built_with_a_custom_code_and_description(): void
    {
        $error = new InternalError('id', 'Custom', 'Custom description', ['detail']);

        self::assertSame([4, 'id', 'Custom', 'Custom description', ['detail']], [
            $error->messageTypeID,
            $error->getUniqueId(),
            $error->errorCode,
            $error->errorDescription,
            $error->errorDetails,
        ]);
    }
}
