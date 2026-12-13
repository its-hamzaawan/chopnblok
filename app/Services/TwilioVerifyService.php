<?php

namespace App\Services;

use RuntimeException;
use Twilio\Rest\Client;

class TwilioVerifyService
{
    private Client $client;

    private string $verifyServiceSid;

    public function __construct()
    {
        $accountSid = config('services.twilio.account_sid');
        $authToken = config('services.twilio.auth_token');
        $verifyServiceSid = config(
            'services.twilio.verify_service_sid'
        );

        if (! $accountSid || ! $authToken || ! $verifyServiceSid) {
            throw new RuntimeException(
                'Twilio credentials are missing from the Laravel configuration.'
            );
        }

        $this->client = new Client($accountSid, $authToken);
        $this->verifyServiceSid = $verifyServiceSid;
    }

    public function sendSmsCode(string $phone): string
    {
        $verification = $this->client
            ->verify
            ->v2
            ->services($this->verifyServiceSid)
            ->verifications
            ->create($phone, 'sms');

        return $verification->status;
    }

    public function checkCode(string $phone, string $code): bool
    {
        $verification = $this->client
            ->verify
            ->v2
            ->services($this->verifyServiceSid)
            ->verificationChecks
            ->create([
                'to' => $phone,
                'code' => $code,
            ]);

        return $verification->status === 'approved';
    }
}