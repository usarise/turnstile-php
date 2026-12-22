<?php

declare(strict_types=1);

namespace TurnstileTests\Client;

use PHPUnit\Framework\Attributes\RequiresPhp;
use PHPUnit\Framework\TestCase;
use Turnstile\Client\RequestParameters;

final class RequestParametersTest extends TestCase {
    public function testToArrayShort(): void {
        $requestParams = new RequestParameters(
            'secret',
            'response',
        );

        $this->assertSame(
            [
                'secret' => 'secret',
                'response' => 'response',
            ],
            $requestParams->toArray(),
        );
        $this->assertSame(
            '{"secret":"secret","response":"response"}',
            json_encode($requestParams),
        );
        $this->assertSame(
            [
                'secret' => 'secret',
                'response' => 'response',
            ],
            $requestParams->jsonSerialize(),
        );
    }

    public function testToArrayFull(): void {
        $requestParams = new RequestParameters(
            'secret',
            'response',
            'remoteip',
            'idempotencyKey',
        );

        $this->assertSame(
            [
                'secret' => 'secret',
                'response' => 'response',
                'remoteip' => 'remoteip',
                'idempotency_key' => 'idempotencyKey',
            ],
            $requestParams->toArray(),
        );
        $this->assertSame(
            '{"secret":"secret","response":"response","remoteip":"remoteip","idempotency_key":"idempotencyKey"}',
            json_encode($requestParams),
        );
        $this->assertSame(
            [
                'secret' => 'secret',
                'response' => 'response',
                'remoteip' => 'remoteip',
                'idempotency_key' => 'idempotencyKey',
            ],
            $requestParams->jsonSerialize(),
        );
    }

    public function testToStringShort(): void {
        $requestParams = new RequestParameters(
            'secret',
            'response',
        );

        $this->assertSame(
            'secret=secret&response=response',
            (string) $requestParams,
        );
    }

    public function testToStringFull(): void {
        $requestParams = new RequestParameters(
            'secret',
            'response',
            'remoteip',
            'idempotencyKey',
        );

        $this->assertSame(
            'secret=secret&response=response&remoteip=remoteip&idempotency_key=idempotencyKey',
            (string) $requestParams,
        );
    }

    public function testDebugInfo(): void {
        $requestParams = new RequestParameters(
            '1x0000000000000000000000000000000AA',
            'ResponseRequestParameters',
            'RemoteIpRequestParameters',
            '123e4567-e89b-12d3-a456-426655440000',
        );

        ob_start();

        try {
            var_dump($requestParams);
        } finally {
            $dumped = (string) ob_get_clean();
        }

        foreach ([$dumped, print_r($requestParams, true)] as $output) {
            $this->assertStringNotContainsString('1x0000000000000000000000000000000AA', $output);
            $this->assertStringContainsString('ResponseRequestParameters', $output);
            $this->assertStringContainsString('RemoteIpRequestParameters', $output);
            $this->assertStringNotContainsString('123e4567-e89b-12d3-a456-426655440000', $output);

            $this->assertStringContainsString('SensitiveParameterValue', $output);
        }
    }

    #[RequiresPhp('>= 8.2')]
    public function testSecretIsMaskedInStackTrace(): void {
        $exceptionIgnoreArgs = ini_set(
            'zend.exception_ignore_args',
            '0',
        );

        $secretKey = 'secretKey';
        $idempotencyKey = 'idempotencyKey';

        try {
            // @phpstan-ignore-next-line argument.missing
            $requestParams = new RequestParameters(
                secret: $secretKey,
                idempotency_key: $idempotencyKey,
            );
        } catch (\Throwable $throwable) {
            $args = $throwable->getTrace()[0]['args'] ?? null;

            $firstArg = $args[0] ?? null;
            $secondArg = $args[3] ?? null;

            $this->assertInstanceOf(
                \SensitiveParameterValue::class,
                $firstArg,
            );
            $this->assertStringNotContainsString(
                $secretKey,
                $throwable->getTraceAsString(),
            );
            $this->assertSame(
                $secretKey,
                $firstArg->getValue(),
            );

            $this->assertInstanceOf(
                \SensitiveParameterValue::class,
                $secondArg,
            );
            $this->assertStringNotContainsString(
                $idempotencyKey,
                $throwable->getTraceAsString(),
            );
            $this->assertSame(
                $idempotencyKey,
                $secondArg->getValue(),
            );
        } finally {
            if ($exceptionIgnoreArgs !== false) {
                ini_set(
                    'zend.exception_ignore_args',
                    $exceptionIgnoreArgs,
                );
            }
        }
    }
}
