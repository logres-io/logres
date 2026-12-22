<?php

declare(strict_types=1);

namespace Logres\Tests\Support;

use GuzzleHttp\Psr7\Request;
use GuzzleHttp\Psr7\Response;
use Logres\Client\Auth\TokenProviderInterface;
use Logres\Client\GeneratedClientFactory;
use Logres\Client\LogresClient;
use Logres\Generated\Client as GeneratedClient;
use Symfony\Component\HttpClient\MockHttpClient;
use Symfony\Component\HttpClient\Response\MockResponse;

/**
 * A LogresClient whose generated client is the one the factory builds, over a
 * transport that answers from a queue and records what was sent.
 */
final class GeneratedClientHarness
{
    /**
     * @param list<Response> $responses
     * @param \ArrayObject<int, array{request: Request}> $history
     */
    public static function client(array $responses, \ArrayObject $history, string $baseUrl = 'https://fc.test'): LogresClient
    {
        $transport = new MockHttpClient(static function (string $method, string $url, array $options) use (&$responses, $history): MockResponse {
            $headers = [];
            foreach ($options['headers'] as $line) {
                [$name, $value] = explode(': ', $line, 2);
                $headers[$name][] = $value;
            }
            $history[] = ['request' => new Request($method, $url, $headers, $options['body'] ?? '')];

            $next = array_shift($responses) ?? throw new \LogicException("Unexpected request: {$method} {$url}");

            return new MockResponse((string) $next->getBody(), [
                'http_code' => $next->getStatusCode(),
                'response_headers' => $next->getHeaders(),
            ]);
        });
        $provider = new class implements TokenProviderInterface {
            public function getAccessToken(): string { return 'tok'; }
            public function refreshToken(): string { return 'tok'; }
        };
        $generated = GeneratedClientFactory::create($provider, $baseUrl, $transport);

        return new class($provider, $generated, $baseUrl) extends LogresClient {
            public function __construct(TokenProviderInterface $p, private readonly GeneratedClient $g, string $baseUrl)
            {
                parent::__construct(tokenProvider: $p, baseUrl: $baseUrl);
            }

            public function generated(): GeneratedClient
            {
                return $this->g;
            }
        };
    }
}
