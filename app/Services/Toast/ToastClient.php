<?php

declare(strict_types=1);

namespace App\Services\Toast;

use App\Exceptions\ToastApiException;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use RuntimeException;
use Throwable;

class ToastClient
{
    private const TOKEN_CACHE_KEY = 'toast:oauth:access-token';

    public function accessToken(): string
    {
        $this->assertConfigured();

        return Cache::remember(
            self::TOKEN_CACHE_KEY,
            config('toast.token_cache_seconds', 82_800),
            fn (): string => $this->requestAccessToken()
        );
    }

    public function get(
        string $path,
        string $restaurantGuid,
        array $query = [],
    ): array {
        return $this->send(
            method: 'get',
            path: $path,
            restaurantGuid: $restaurantGuid,
            options: $query,
        );
    }

    public function post(
        string $path,
        string $restaurantGuid,
        array $payload = [],
    ): array {
        return $this->send(
            method: 'post',
            path: $path,
            restaurantGuid: $restaurantGuid,
            options: $payload,
        );
    }

    private function send(
        string $method,
        string $path,
        string $restaurantGuid,
        array $options,
        bool $retriedAfterUnauthorized = false,
    ): array {
        try {
            $request = $this->authenticatedRequest(
                $restaurantGuid
            );

            $response = match ($method) {
                'get' => $request->get(
                    $this->url($path),
                    $options
                ),

                'post' => $request->post(
                    $this->url($path),
                    $options
                ),

                default => throw new RuntimeException(
                    "Unsupported Toast method: {$method}"
                ),
            };

            if (
                $response->unauthorized()
                && ! $retriedAfterUnauthorized
            ) {
                Cache::forget(self::TOKEN_CACHE_KEY);

                return $this->send(
                    method: $method,
                    path: $path,
                    restaurantGuid: $restaurantGuid,
                    options: $options,
                    retriedAfterUnauthorized: true,
                );
            }

            return $this->handleResponse($response, $path);
        } catch (ToastApiException $exception) {
            throw $exception;
        } catch (Throwable $exception) {
            Log::error('Unexpected Toast API failure', [
                'path' => $path,
                'restaurant_guid' => $restaurantGuid,
                'message' => $exception->getMessage(),
            ]);

            throw new ToastApiException(
                message: 'Unable to communicate with Toast.',
                previous: $exception,
            );
        }
    }

    private function authenticatedRequest(
        string $restaurantGuid
    ): PendingRequest {
        return Http::acceptJson()
            ->asJson()
            ->withToken($this->accessToken())
            ->withHeaders([
                'Toast-Restaurant-External-ID' =>
                    $restaurantGuid,
            ])
            ->connectTimeout(
                config('toast.connect_timeout', 10)
            )
            ->timeout(config('toast.timeout', 30))
            ->retry(
                times: 3,
                sleepMilliseconds: 500,
                throw: false
            );
    }

    private function requestAccessToken(): string
    {
        $response = Http::acceptJson()
            ->asJson()
            ->connectTimeout(
                config('toast.connect_timeout', 10)
            )
            ->timeout(config('toast.timeout', 30))
            ->retry(
                times: 3,
                sleepMilliseconds: 500,
                throw: false
            )
            ->post(
                $this->url(
                    '/authentication/v1/authentication/login'
                ),
                [
                    'clientId' => config('toast.client_id'),
                    'clientSecret' => config(
                        'toast.client_secret'
                    ),
                    'userAccessType' =>
                        'TOAST_MACHINE_CLIENT',
                ]
            );

        $data = $this->handleResponse(
            $response,
            '/authentication/v1/authentication/login'
        );

        $token = data_get($data, 'token.accessToken');

        if (! is_string($token) || blank($token)) {
            throw new ToastApiException(
                'Toast authentication response did not contain an access token.'
            );
        }

        return $token;
    }

    private function handleResponse(
        Response $response,
        string $path
    ): array {
        if ($response->successful()) {
            $json = $response->json();

            return is_array($json) ? $json : [];
        }

        $data = $response->json();

        Log::error('Toast API request failed', [
            'path' => $path,
            'status' => $response->status(),
            'response' => $data ?: $response->body(),
        ]);

        throw new ToastApiException(
            message: data_get(
                $data,
                'message',
                "Toast API request failed with status {$response->status()}."
            ),
            statusCode: $response->status(),
            responseData: is_array($data) ? $data : [],
        );
    }

    private function url(string $path): string
    {
        return config('toast.base_url')
            . '/'
            . ltrim($path, '/');
    }

    private function assertConfigured(): void
    {
        if (! config('toast.enabled')) {
            throw new ToastApiException(
                'Toast integration is disabled.'
            );
        }

        foreach (
            ['base_url', 'client_id', 'client_secret']
            as $key
        ) {
            if (blank(config("toast.{$key}"))) {
                throw new ToastApiException(
                    "Toast configuration [{$key}] is missing."
                );
            }
        }
    }
}