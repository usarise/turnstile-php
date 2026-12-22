<?php

declare(strict_types=1);

namespace Turnstile\Client\Abstract;

use Turnstile\Exception\UnexpectedValueException;

/**
 * @api
 */
abstract class RequestParameters implements \JsonSerializable, \Stringable {
    /**
     * @return array<string, string>
     */
    final public function toArray(): array {
        $result = [];

        foreach (get_object_vars($this) as $key => $value) {
            if (\is_string($value)) {
                $result[(string) $key] = $value;
            } elseif ($value !== null) {
                throw new UnexpectedValueException(
                    \sprintf(
                        'Property "%s" must be string or null, %s given.',
                        $key,
                        get_debug_type($value),
                    ),
                );
            }
        }

        return $result;
    }

    /**
     * @return array<string, string>
     */
    final public function jsonSerialize(): array {
        return $this->toArray();
    }

    final public function __toString(): string {
        return http_build_query(
            data: $this->toArray(),
            arg_separator: '&',
        );
    }
}
