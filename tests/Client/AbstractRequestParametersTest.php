<?php

declare(strict_types=1);

namespace TurnstileTests\Client;

use PHPUnit\Framework\TestCase;
use Turnstile\Exception\UnexpectedValueException;

final class AbstractRequestParametersTest extends TestCase {
    public function testToArray(): void {
        $requestParams = new Abstract\RequestParameters(
            'test',
        );

        $this->assertSame(
            ['test' => 'test'],
            $requestParams->toArray(),
        );
        $this->assertSame(
            '{"test":"test"}',
            json_encode($requestParams),
        );
        $this->assertSame(
            ['test' => 'test'],
            $requestParams->jsonSerialize(),
        );
    }

    public function testBadToArray(): void {
        $this->expectException(UnexpectedValueException::class);
        $this->expectExceptionMessage(
            'Property "payload" must be string or null, array given.',
        );

        $requestParams = new Abstract\BadRequestParameters([]);
        $requestParams->toArray();
    }

    public function testToString(): void {
        $requestParams = new Abstract\RequestParameters(
            'test',
        );

        $this->assertSame(
            'test=test',
            (string) $requestParams,
        );
    }
}
