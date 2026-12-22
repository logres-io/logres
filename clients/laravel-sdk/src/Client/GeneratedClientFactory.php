<?php

declare(strict_types=1);

namespace Logres\Client;

use Logres\Client\Auth\OidcHttpClient;
use Logres\Client\Auth\TokenProviderInterface;
use Logres\Generated\Client as GeneratedClient;
use Symfony\Component\HttpClient\HttpClient;
use Symfony\Contracts\HttpClient\HttpClientInterface;

class GeneratedClientFactory
{
    /**
     * @param HttpClientInterface|null $httpClient Transport to use instead of Symfony's default (a
     *                                             proxy, tracing or a mock); the base URL, the
     *                                             token and the redirect rule are applied to it
     */
    public static function create(
        TokenProviderInterface $tokenProvider,
        string $baseUrl,
        ?HttpClientInterface $httpClient = null
    ): GeneratedClient {
        $httpClient = ($httpClient ?? HttpClient::create())->withOptions([
            'base_uri' => $baseUrl,
            // Redirects are returned, not followed.
            'max_redirects' => 0,
        ]);

        return GeneratedClient::create(new OidcHttpClient($httpClient, $tokenProvider));
    }
}
