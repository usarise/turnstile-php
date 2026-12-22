<?php

declare(strict_types=1);

namespace Turnstile\Client;

use Psr\Http\Client\ClientInterface as PsrHttpClientInterface;
use Psr\Http\Message\{RequestFactoryInterface, RequestInterface, ResponseInterface, StreamFactoryInterface};
use Turnstile\Client\Abstract\RequestParameters as AbstractRequestParameters;
use Turnstile\Exception\InvalidArgumentException;
use Turnstile\TurnstileInterface;

/**
 * @api
 */
final class Client {
    public readonly RequestFactoryInterface $requestFactory;

    public readonly StreamFactoryInterface $streamFactory;

    public function __construct(
        public readonly PsrHttpClientInterface $httpClient,
        ?RequestFactoryInterface $requestFactory = null,
        ?StreamFactoryInterface $streamFactory = null,
        public readonly string $siteVerifyUrl = TurnstileInterface::SITE_VERIFY_URL,
        public readonly ContentType $contentType = ContentType::FormUrlencoded,
    ) {
        $requestFactory ??= $httpClient;
        $streamFactory ??= $requestFactory;

        if (!$requestFactory instanceof RequestFactoryInterface) {
            throw new InvalidArgumentException(
                'Argument #1 ($httpClient) or argument #2 ($requestFactory) must be support implement '
                 . RequestFactoryInterface::class,
            );
        }

        if (!$streamFactory instanceof StreamFactoryInterface) {
            throw new InvalidArgumentException(
                'Argument #1 ($httpClient) or argument #2 ($requestFactory) or argument #3 ($streamFactory) must be support implement '
                 . StreamFactoryInterface::class,
            );
        }

        $this->requestFactory = $requestFactory;
        $this->streamFactory = $streamFactory;
    }

    public function createRequest(AbstractRequestParameters $requestParameters): RequestInterface {
        $body = match ($this->contentType) {
            ContentType::FormUrlencoded => (string) $requestParameters,
            ContentType::Json => json_encode($requestParameters, JSON_THROW_ON_ERROR),
        };

        return $this->requestFactory
            ->createRequest('POST', $this->siteVerifyUrl)
            ->withHeader('Content-Type', $this->contentType->value)
            ->withBody(
                $this->streamFactory->createStream($body),
            )
        ;
    }

    public function sendRequest(AbstractRequestParameters $requestParameters): ResponseInterface {
        return $this->httpClient->sendRequest(
            $this->createRequest(
                $requestParameters,
            ),
        );
    }
}
