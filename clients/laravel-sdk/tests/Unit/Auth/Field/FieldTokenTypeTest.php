<?php

declare(strict_types=1);

namespace Logres\Tests\Unit\Auth\Field;

use Logres\Auth\Field\FieldTokenException;
use Logres\Tests\Support\FieldMint;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

/** Which JOSE `typ` values a field access token may carry. */
final class FieldTokenTypeTest extends TestCase
{
    private const URL = 'https://app.example.test/api/orders';

    /** @return array<string, array{0: string}> */
    public static function fieldTypes(): array
    {
        return ['legacy' => ['fc-field+jwt'], 'logres' => ['logres-field+jwt']];
    }

    #[DataProvider('fieldTypes')]
    public function test_both_field_token_types_are_accepted(string $typ): void
    {
        $mint = new FieldMint();
        $token = $mint->token([], $typ);

        $principal = $mint->verifier()->verify('DPoP ' . $token, $mint->proof($token, 'GET', self::URL), 'GET', self::URL);

        $this->assertSame('W001', $principal->workerCode);
    }

    public function test_another_type_is_refused(): void
    {
        $mint = new FieldMint();
        $token = $mint->token([], 'other-field+jwt');

        try {
            $mint->verifier()->verify('DPoP ' . $token, $mint->proof($token, 'GET', self::URL), 'GET', self::URL);
            $this->fail('credential was accepted');
        } catch (FieldTokenException $e) {
            $this->assertSame('wrong_typ', $e->reason);
        }
    }
}
