<?php

declare(strict_types=1);

namespace TurnstileTests;

use PHPUnit\Framework\TestCase;
use Turnstile\Exception\{InvalidArgumentException, TurnstileExceptionInterface};

final class ExceptionTest extends TestCase {
    public function testInvalidArgumentException(): void {
        $exception = new InvalidArgumentException();

        $this->assertInstanceOf(TurnstileExceptionInterface::class, $exception);
        $this->assertInstanceOf(\InvalidArgumentException::class, $exception);
    }
}
