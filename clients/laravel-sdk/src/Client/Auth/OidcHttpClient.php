<?php

declare(strict_types=1);

namespace Logres\Client\Auth;

use Symfony\Component\HttpClient\DecoratorTrait;
use Symfony\Contracts\HttpClient\HttpClientInterface;
use Symfony\Contracts\HttpClient\ResponseInterface;

/**
 * Puts the current access token on every request of the generated client.
 * The token is asked for per request, so a refreshed one is picked up.
 */
class OidcHttpClient implements HttpClientInterface
{
    use DecoratorTrait {
        DecoratorTrait::__construct as private decorate;
    }

    public function __construct(
        HttpClientInterface $client,
        private readonly TokenProviderInterface $tokenProvider
    ) {
        $this->decorate($client);
    }

    public function request(string $method, string $url, array $options = []): ResponseInterface
    {
        // The generated client asks for paths below the configured base URL.
        // A URL naming its own host gets no token.
        if (!str_contains(strtok($url, '?') ?: '', '://') && !str_starts_with($url, '//')) {
            $options['auth_bearer'] = $this->tokenProvider->getAccessToken();
        }

        return $this->client->request($method, $url, $options);
    }
}
