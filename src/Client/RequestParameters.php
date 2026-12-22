<?php

declare(strict_types=1);

namespace Turnstile\Client;

use Turnstile\Client\Abstract\RequestParameters as AbstractRequestParameters;

/**
 * @internal
 */
final class RequestParameters extends AbstractRequestParameters {
    public function __construct(
        #[\SensitiveParameter]
        public readonly string $secret,
        public readonly string $response,
        public readonly ?string $remoteip = null,
        #[\SensitiveParameter]
        public readonly ?string $idempotency_key = null,
    ) {}

    /**
     * @return array<mixed>
     */
    public function __debugInfo(): array {
        return [
            ...get_object_vars($this),
            'secret' => new \SensitiveParameterValue($this->secret),
            'idempotency_key' => new \SensitiveParameterValue($this->idempotency_key),
        ];
    }
}
