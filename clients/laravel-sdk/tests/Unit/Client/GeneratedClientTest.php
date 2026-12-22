<?php

declare(strict_types=1);

namespace Logres\Tests\Unit\Client;

use GuzzleHttp\Psr7\Response;
use Logres\Client\Auth\OidcHttpClient;
use Logres\Client\Auth\TokenProviderInterface;
use Logres\Generated\Client as GeneratedClient;
use Logres\Generated\Exception\SetFieldWorkerPhotoDefaultException;
use Logres\Generated\Model\FieldWorkerResponse;
use Logres\Generated\Model\UpdateFieldWorkerRequest;
use Logres\Tests\Support\GeneratedClientHarness;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Symfony\Component\HttpClient\MockHttpClient;
use Symfony\Component\HttpClient\Response\MockResponse;

/**
 * What the generated client and its factory promise the SDK's users.
 */
final class GeneratedClientTest extends TestCase
{
    private \ArrayObject $history;

    /** @param list<Response> $responses */
    private function generated(array $responses, string $baseUrl = 'https://fc.test'): GeneratedClient
    {
        $this->history = new \ArrayObject();

        return GeneratedClientHarness::client($responses, $this->history, $baseUrl)->generated();
    }

    private function json(array $body, int $status = 200, array $headers = []): Response
    {
        return new Response($status, $headers + ['Content-Type' => 'application/json'], json_encode($body));
    }

    public function test_each_request_goes_to_the_base_url_with_the_token(): void
    {
        $this->generated([$this->json(['id' => 'fwu_1'])])->getFieldWorker('fwu_1');

        $request = $this->history[0]['request'];
        $this->assertSame('https://fc.test/api/field-workers/fwu_1', (string) $request->getUri());
        $this->assertSame('Bearer tok', $request->getHeaderLine('Authorization'));
    }

    /** @return array<string, array{string}> */
    public static function dotSegments(): array
    {
        return ['parent' => ['..'], 'current' => ['.']];
    }

    #[DataProvider('dotSegments')]
    public function test_a_dot_path_parameter_is_refused_before_anything_is_sent(string $id): void
    {
        $api = $this->generated([]);
        try {
            $api->deleteFieldWorker($id);
            $this->fail('expected a refusal');
        } catch (\InvalidArgumentException $e) {
            $this->assertStringContainsString('path segment', $e->getMessage());
        }
        $this->assertCount(0, $this->history);
    }

    public function test_a_string_body_naming_a_local_file_is_sent_as_the_string(): void
    {
        $this->generated([$this->json(['id' => 'fwu_1'])])->setFieldWorkerPhoto('fwu_1', __FILE__);

        $this->assertSame(__FILE__, (string) $this->history[0]['request']->getBody());
    }

    public function test_a_url_naming_its_own_host_gets_no_token(): void
    {
        $sent = new \ArrayObject();
        $provider = new class implements TokenProviderInterface {
            public function getAccessToken(): string { return 'tok'; }
            public function refreshToken(): string { return 'tok'; }
        };
        $client = new OidcHttpClient(new MockHttpClient(static function (string $m, string $url, array $options) use ($sent): MockResponse {
            $sent[] = implode("\n", $options['headers']);

            return new MockResponse('');
        }), $provider);

        $client->request('GET', 'https://elsewhere.test/api/x')->getStatusCode();

        $this->assertStringNotContainsString('tok', $sent[0]);
    }

    public function test_a_redirect_is_not_followed(): void
    {
        $api = $this->generated([new Response(302, ['Location' => 'https://elsewhere.test/'])]);
        try {
            $api->getFieldWorker('fwu_1');
        } catch (\Logres\Generated\Exception\ApiException) {
        }
        $this->assertCount(1, $this->history);
    }

    public function test_a_refusal_is_thrown_with_the_platform_error(): void
    {
        $api = $this->generated([$this->json(['error' => 'PHOTO_TOO_LARGE', 'message' => 'too large'], 413)]);
        try {
            $api->setFieldWorkerPhoto('fwu_1', 'x');
            $this->fail('expected an exception');
        } catch (SetFieldWorkerPhotoDefaultException $e) {
            $this->assertSame(413, $e->getCode());
            $this->assertSame('PHOTO_TOO_LARGE', $e->getErrorModel()?->getError());
        }
    }

    public function test_a_field_the_answer_left_out_reads_as_null(): void
    {
        $worker = $this->generated([$this->json(['id' => 'fwu_1', 'phone' => null])])->getFieldWorker('fwu_1');

        $this->assertInstanceOf(FieldWorkerResponse::class, $worker);
        $this->assertSame('fwu_1', $worker->getId());
        $this->assertNull($worker->getName());
        $this->assertFalse($worker->isInitialized('name'));
        $this->assertTrue($worker->isInitialized('phone'));
    }

    public function test_a_get_is_sent_when_called_not_when_read(): void
    {
        $this->generated([$this->json(['id' => 'fwu_1'])])->getFieldWorker('fwu_1');

        $this->assertCount(1, $this->history);
    }

    public function test_fields_never_set_are_left_out_of_a_request(): void
    {
        $api = $this->generated([$this->json(['id' => 'fwu_1']), $this->json(['id' => 'fwu_1'])]);

        $api->updateFieldWorker('fwu_1', (new UpdateFieldWorkerRequest())->setName('Ann'));
        $api->updateFieldWorker('fwu_1', new UpdateFieldWorkerRequest());

        $this->assertSame('{"name":"Ann"}', (string) $this->history[0]['request']->getBody());
        $this->assertSame('{}', (string) $this->history[1]['request']->getBody());
    }

    public function test_no_operation_declares_a_credential_of_its_own(): void
    {
        // The token is the factory's alone; should the spec gain security
        // schemes, how they combine with it needs a look.
        foreach (glob(__DIR__ . '/../../../src/Generated/Endpoint/*.php') as $file) {
            $this->assertMatchesRegularExpression('/function getAuthenticationScopes\(\): array\s*\{\s*return \[\];/', (string) file_get_contents($file), $file);
        }
    }
}
