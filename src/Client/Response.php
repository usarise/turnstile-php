<?php

declare(strict_types=1);

namespace Turnstile\Client;

use Psr\Http\Message\ResponseInterface;
use Turnstile\Client\Abstract\Response as AbstractResponse;
use Turnstile\Error\Codes as ErrorCode;

/**
 * @api
 */
final class Response extends AbstractResponse {
    /**
     * @param array<int, string> $errorCodes
     * @param array<string, mixed>|null $metadata
     * @param array<int, string>|null $messages
     * @param array<string, mixed> $jsonDecoded
     */
    public function __construct(
        public readonly bool $success,
        public readonly array $errorCodes,
        public readonly ?string $challengeTs = null,
        public readonly ?string $hostname = null,
        public readonly ?string $action = null,
        public readonly ?string $cdata = null,
        public readonly ?array $metadata = null,
        public readonly ?array $messages = null,
        public readonly ?ResponseInterface $httpResponse = null,
        public readonly array $jsonDecoded = [],
        public readonly string $httpBody = '',
    ) {}

    public static function decode(ResponseInterface $httpResponse): static {
        $httpBody = (string) $httpResponse->getBody();

        try {
            $jsonDecoded = json_decode(
                json: $httpBody,
                associative: true,
                flags: JSON_THROW_ON_ERROR,
            );

            if (!$jsonDecoded) {
                return new self(
                    success: false,
                    errorCodes: [ErrorCode::UNKNOWN_ERROR],
                    httpResponse: $httpResponse,
                    httpBody: $httpBody,
                );
            }

            if (!\is_array($jsonDecoded)) {
                return new self(
                    success: false,
                    errorCodes: [ErrorCode::UNKNOWN_ERROR],
                    httpResponse: $httpResponse,
                    httpBody: $httpBody,
                );
            }

            /**
             * @var array{
             *     success?: bool,
             *     error-codes?: array<int, string>,
             *     challenge_ts?: string|null,
             *     hostname?: string|null,
             *     action?: string|null,
             *     cdata?: string|null,
             *     metadata?: array<string, mixed>|null,
             *     messages?: array<int, string>|null,
             * } $jsonDecoded
             */
            $success = $jsonDecoded['success'] ?? false;
            $errorCodes = $jsonDecoded['error-codes'] ?? [];

            if ($success === false && $errorCodes === []) {
                $errorCodes[] = ErrorCode::UNKNOWN_ERROR;
            }

            return new self(
                success: $success,
                errorCodes: $errorCodes,
                challengeTs: $jsonDecoded['challenge_ts'] ?? null,
                hostname: $jsonDecoded['hostname'] ?? null,
                action: $jsonDecoded['action'] ?? null,
                cdata: $jsonDecoded['cdata'] ?? null,
                metadata: $jsonDecoded['metadata'] ?? null,
                messages: $jsonDecoded['messages'] ?? null,
                httpResponse: $httpResponse,
                jsonDecoded: $jsonDecoded,
                httpBody: $httpBody,
            );
        } catch (\JsonException $jsonException) {
            return new self(
                success: false,
                errorCodes: [ErrorCode::INVALID_JSON],
                messages: [$jsonException->getMessage()],
                httpResponse: $httpResponse,
                httpBody: $httpBody,
            );
        } catch (\Throwable $throwable) {
            return new self(
                success: false,
                errorCodes: [ErrorCode::UNEXPECTED_RESPONSE],
                messages: [$throwable->getMessage()],
                httpResponse: $httpResponse,
                httpBody: $httpBody,
            );
        }
    }

    public function hasErrorCode(string $errorCode): bool {
        return \in_array(
            $errorCode,
            $this->errorCodes,
            true,
        );
    }

    /**
     * @param array<int, string> $errorCodes
     */
    public function withErrorCodes(array $errorCodes): self {
        return new self(
            success: false,
            errorCodes: [
                ...$this->errorCodes,
                ...$errorCodes,
            ],
            challengeTs: $this->challengeTs,
            hostname: $this->hostname,
            action: $this->action,
            cdata: $this->cdata,
            metadata: $this->metadata,
            messages: $this->messages,
            httpResponse: $this->httpResponse,
            jsonDecoded: $this->jsonDecoded,
            httpBody: $this->httpBody,
        );
    }
}
