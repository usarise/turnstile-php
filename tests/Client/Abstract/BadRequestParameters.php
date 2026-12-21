<?php

declare(strict_types=1);

namespace TurnstileTests\Client\Abstract;

use Turnstile\Client\Abstract\RequestParameters as AbstractRequestParameters;

/**
 * @internal
 */
final class BadRequestParameters extends AbstractRequestParameters {
    /**
     * @param array<string, mixed> $payload
     */
    public function __construct(
        public readonly array $payload,
    ) {}
}
