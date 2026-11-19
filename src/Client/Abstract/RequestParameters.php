<?php

declare(strict_types=1);

namespace Turnstile\Client\Abstract;

/**
 * @api
 */
abstract class RequestParameters implements \Stringable {
    /**
     * @return array<string, string>
     */
    final public function toArray(): array {
        return array_filter(
            get_object_vars($this),
            static fn(?string $value): bool => $value !== null,
        );
    }

    final public function __toString(): string {
        return http_build_query(
            data: get_object_vars($this),
            arg_separator: '&',
        );
    }
}
