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
        protected readonly array $jsonDecoded = [],
        protected readonly string $httpBody = '',
    ) {}

    abstract public static function decode(ResponseInterface $httpResponse): static;

    /**
     * @return array<string, mixed>
     */
    final public function toArray(): array {
        $properties = get_object_vars($this);

        unset(
            $properties['httpResponse'],
            $properties['jsonDecoded'],
            $properties['httpBody'],
        );

        return $properties;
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
