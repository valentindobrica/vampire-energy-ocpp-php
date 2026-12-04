<?php

declare(strict_types=1);

use PHPUnit\Framework\TestCase;
use VampireEnergy\Ocpp\JsonSchemaValidator;
use VampireEnergy\Ocpp\MessageParser;
use VampireEnergy\Ocpp\V201\CallResults\TransactionEvent as TransactionEventResult;
use VampireEnergy\Ocpp\V201\Calls\CostUpdated;
use VampireEnergy\Ocpp\Version;

/**
 * JSON schema "number" properties accept decimals, so they must be typed as float.
 * Typed as int, PHP silently truncates 12.75 to 12 (with a deprecation notice).
 */
final class DecimalNumberTest extends TestCase
{
    public function test_v201_cost_updated_keeps_decimal_total_cost(): void
    {
        $call = CostUpdated::fromPayload([
            'totalCost' => 12.75,
            'transactionId' => 'tx-1',
        ]);

        self::assertSame(12.75, $call->totalCost);
        self::assertSame('{"totalCost":12.75,"transactionId":"tx-1"}', json_encode($call->getPayload()));
        self::assertNull(JsonSchemaValidator::check($call, Version::V201));
    }

    public function test_v201_transaction_event_result_keeps_decimal_total_cost_from_wire(): void
    {
        $result = MessageParser::parse(
            [3, 'tx-evt-1', ['totalCost' => 3.4]],
            Version::V201,
            'TransactionEvent',
        );

        self::assertInstanceOf(TransactionEventResult::class, $result);
        self::assertSame(3.4, $result->totalCost);
    }

    public function test_v21_cost_updated_keeps_decimal_total_cost(): void
    {
        $call = VampireEnergy\Ocpp\V21\Calls\CostUpdated::fromPayload([
            'totalCost' => 12.75,
            'transactionId' => 'tx-1',
        ]);

        self::assertSame(12.75, $call->totalCost);
        self::assertNull(JsonSchemaValidator::check($call, Version::V21));
    }

    public function test_whole_numbers_are_still_accepted(): void
    {
        $call = CostUpdated::fromPayload([
            'totalCost' => 12,
            'transactionId' => 'tx-1',
        ]);

        self::assertEquals(12, $call->totalCost);
        self::assertNull(JsonSchemaValidator::check($call, Version::V201));
    }
}
