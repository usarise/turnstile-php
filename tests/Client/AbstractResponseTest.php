<?php

declare(strict_types=1);

namespace TurnstileTests\Client;

use Nyholm\Psr7\Factory\Psr17Factory;
use PHPUnit\Framework\TestCase;
use Psr\Http\Message\ResponseInterface;

final class AbstractResponseTest extends TestCase {
    public function testDecode(): void {
        $createResponse = $this->createResponse(
            '{"success":true}',
        );

        $responseDecode = Abstract\Response::decode(
            $createResponse,
        );

        $this->assertTrue($responseDecode->success);
        $this->assertSame(
            [],
            $responseDecode->errorCodes,
        );

        $this->assertInstanceOf(
            ResponseInterface::class,
            $responseDecode->httpResponse,
        );
        $this->assertSame(
            $createResponse,
            $responseDecode->httpResponse,
        );
        $this->assertSame(
            200,
            $responseDecode->httpResponse->getStatusCode(),
        );

        $this->assertSame(
            [
                'success' => true,
                'errorCodes' => [],
            ],
            $responseDecode->toArray(),
        );

        $this->assertSame(
            "{\n\u{0020}\u{0020}\u{0020}\u{0020}\"success\":\u{0020}true,\n\u{0020}\u{0020}\u{0020}\u{0020}\"error-codes\": []\n}",
            json_encode($responseDecode, JSON_PRETTY_PRINT),
        );
        $this->assertSame(
            ['success' => true, 'error-codes' => []],
            $responseDecode->jsonSerialize(),
        );
        $this->assertSame(
            ['success' => true, 'error-codes' => []],
            $responseDecode->jsonDecoded,
        );
        $this->assertSame(
            '{"success":true}',
            $responseDecode->httpBody,
        );
        $this->assertSame(
            '{"success":true}',
            (string) $responseDecode,
        );
    }

    public function testToArrayJsonDecoded(): void {
        $response = new Abstract\Response(
            success: true,
            errorCodes: [],
            jsonDecoded: ['test' => 'jsonDecoded'],
        );

        $this->assertSame(
            [
                'success' => true,
                'errorCodes' => [],
            ],
            $response->toArray(),
        );

        $this->assertSame(
            ['test' => 'jsonDecoded'],
            $response->jsonDecoded,
        );
    }

    public function testToString(): void {
        $response = new Abstract\Response(true, []);

        $this->assertSame(
            '',
            $response->httpBody,
        );
        $this->assertSame(
            '',
            (string) $response,
        );

        $response = new Abstract\Response(
            success: false,
            errorCodes: [],
            httpBody: 'httpResponse',
        );

        $this->assertSame(
            'httpResponse',
            $response->httpBody,
        );
        $this->assertSame(
            'httpResponse',
            (string) $response,
        );
    }

    private function createResponse(string $httpBody, int $statusCode = 200): ResponseInterface {
        $psr17Factory = new Psr17Factory();

        return $psr17Factory->createResponse($statusCode)->withBody(
            $psr17Factory->createStream(
                $httpBody,
            ),
        );
    }
}
