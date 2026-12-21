<?php

declare(strict_types=1);

namespace TurnstileTests\Client\Abstract;

use Turnstile\Client\Abstract\RequestParameters as AbstractRequestParameters;

/**
 * @internal
 */
final class RequestParameters extends AbstractRequestParameters {
    public function __construct(
        public readonly string $test,
    ) {}
}
