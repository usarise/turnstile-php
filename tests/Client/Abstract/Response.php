<?php

declare(strict_types=1);

namespace TurnstileTests\Client\Abstract;

use Psr\Http\Message\ResponseInterface;
use Turnstile\Client\Abstract\Response as AbstractResponse;

/**
 * @internal
 */
final class Response extends AbstractResponse {
    /**
     * @param array<int, string> $errorCodes
     * @param array<string, mixed> $jsonDecoded
     */
    public function __construct(
        public readonly bool $success,
        public readonly array $errorCodes,
        public readonly ?ResponseInterface $httpResponse = null,
        public readonly array $jsonDecoded = [],
        public readonly string $httpBody = '',
    ) {}

    public static function decode(ResponseInterface $httpResponse): static {
        $httpBody = (string) $httpResponse->getBody();

        $jsonDecoded = ['success' => true, 'error-codes' => []];
        $success = $jsonDecoded['success'];
        $errorCodes = $jsonDecoded['error-codes'];

        return new self(
            success: $success,
            errorCodes: $errorCodes,
            httpResponse: $httpResponse,
            jsonDecoded: $jsonDecoded,
            httpBody: $httpBody,
        );
    }
}
