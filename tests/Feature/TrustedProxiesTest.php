<?php

declare(strict_types=1);

namespace Tests\Feature;

use Illuminate\Foundation\Testing\TestCase;
use Illuminate\Support\Facades\Route;
use PHPUnit\Framework\Attributes\DataProvider;

final class TrustedProxiesTest extends TestCase
{
    #[DataProvider('proxies')]
    public function test_the_forwarded_address_is_used_only_behind_a_trusted_proxy(?string $trusted, string $expected): void
    {
        config(['trustedproxy.proxies' => $trusted]);
        Route::get('/client-ip', fn () => request()->ip());

        $this->withServerVariables(['REMOTE_ADDR' => '10.0.0.5'])
            ->get('/client-ip', ['X-Forwarded-For' => '203.0.113.7'])
            ->assertContent($expected);
    }

    public static function proxies(): array
    {
        return [
            'none configured' => [null, '10.0.0.5'],
            'proxy trusted' => ['10.0.0.0/8', '203.0.113.7'],
            'another network trusted' => ['192.168.0.0/16', '10.0.0.5'],
        ];
    }
}
