<?php

declare(strict_types=1);

namespace Tests\Feature\Toast;

use App\Exceptions\ToastApiException;
use App\Services\Toast\ToastClient;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class ToastClientTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Cache::flush();

        config([
            'toast.enabled' => true,
            'toast.base_url' => 'https://ws-api.toasttab.com',
            'toast.client_id' => 'test-client-id',
            'toast.client_secret' => 'test-client-secret',
            'toast.token_ttl_buffer' => 120,
        ]);
    }

    public function test_it_requests_and_caches_an_access_token(): void
    {
        Http::fake([
            'https://ws-api.toasttab.com/authentication/v1/authentication/login' =>
                Http::response([
                    'token' => [
                        'accessToken' => 'test-access-token',
                        'expiresIn' => 3600,
                    ],
                ], 200),
        ]);

        $client = app(ToastClient::class);

        $firstToken = $client->accessToken();
        $secondToken = $client->accessToken();

        $this->assertSame(
            'test-access-token',
            $firstToken
        );

        $this->assertSame(
            'test-access-token',
            $secondToken
        );

        Http::assertSentCount(1);

        Http::assertSent(function ($request): bool {
            return $request->url()
                === 'https://ws-api.toasttab.com/authentication/v1/authentication/login'
                && $request['clientId'] === 'test-client-id'
                && $request['clientSecret'] === 'test-client-secret'
                && $request['userAccessType']
                    === 'TOAST_MACHINE_CLIENT';
        });
    }

    public function test_it_throws_an_exception_when_authentication_fails(): void
    {
        Http::fake([
            'https://ws-api.toasttab.com/authentication/v1/authentication/login' =>
                Http::response([
                    'message' => 'Forbidden',
                ], 403),
        ]);

        $this->expectException(
            ToastApiException::class
        );

        $this->expectExceptionMessage(
            'Forbidden'
        );

        app(ToastClient::class)->accessToken();
    }

    public function test_it_sends_an_authenticated_request(): void
    {
        Http::fake([
            'https://ws-api.toasttab.com/authentication/v1/authentication/login' =>
                Http::response([
                    'token' => [
                        'accessToken' => 'test-access-token',
                        'expiresIn' => 3600,
                    ],
                ], 200),

            'https://ws-api.toasttab.com/restaurants/v1/restaurants/test-guid' =>
                Http::response([
                    'guid' => 'test-guid',
                    'restaurantName' => 'Test Restaurant',
                ], 200),
        ]);

        $client = app(ToastClient::class);

        $response = $client->get(
            '/restaurants/v1/restaurants/test-guid',
            restaurantGuid: 'test-guid'
        );

        $this->assertSame(
            'test-guid',
            $response['guid']
        );

        Http::assertSent(function ($request): bool {
            if (
                $request->url()
                !== 'https://ws-api.toasttab.com/restaurants/v1/restaurants/test-guid'
            ) {
                return false;
            }

            return $request->hasHeader(
                'Authorization',
                'Bearer test-access-token'
            ) && $request->hasHeader(
                'Toast-Restaurant-External-ID',
                'test-guid'
            );
        });
    }
}