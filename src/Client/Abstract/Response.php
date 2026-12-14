<?php

declare(strict_types=1);

namespace Turnstile\Client\Abstract;

use Psr\Http\Message\ResponseInterface;

/**
 * @api
 */
abstract class Response implements \JsonSerializable, \Stringable {
    /**
     * @param array<string, mixed> $jsonDecoded
     */
    public function __construct(
        public readonly ?ResponseInterface $httpResponse = null,
        public readonly array $jsonDecoded = [],
        public readonly string $httpBody = '',
    ) {}

    abstract public static function decode(ResponseInterface $httpResponse): static;

    /**
     * @return array<string, mixed>
     */
    final public function toArray(): array {
        $result = [];

        foreach (get_object_vars($this) as $key => $value) {
            if (!\in_array($key, ['httpResponse', 'jsonDecoded', 'httpBody'], true)) {
                $result[(string) $key] = $value;
            }
        }

        return $result;
    }

    /**
     * @return array<string, mixed>
     */
    final public function jsonSerialize(): array {
        return $this->jsonDecoded;
    }

    final public function __toString(): string {
        return $this->httpBody;
    }
}
