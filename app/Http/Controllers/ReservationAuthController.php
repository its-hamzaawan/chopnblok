<?php

namespace App\Http\Controllers;

use App\Services\TwilioVerifyService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Throwable;

class ReservationAuthController extends Controller
{
    public function sendOtp(
        Request $request,
        TwilioVerifyService $twilio
    ): JsonResponse {
        $data = $request->validate([
            'phone' => [
                'required',
                'string',
                'regex:/^\+[1-9][0-9]{7,14}$/',
            ],
        ], [
            'phone.regex' => 'Enter the complete phone number with country code, for example +923001234567.',
        ]);

        $phone = $this->normalizePhone($data['phone']);

        try {
            $status = $twilio->sendSmsCode($phone);
        } catch (Throwable $exception) {
            report($exception);

            return response()->json([
                'message' => $this->twilioErrorMessage($exception),
            ], 422);
        }

        $request->session()->put(
            'reservation_otp_phone',
            $phone
        );

        return response()->json([
            'message' => 'A verification code has been sent to your phone.',
            'status' => $status,
            'masked_phone' => $this->maskPhone($phone),
        ]);
    }

    public function verifyOtp(
        Request $request,
        TwilioVerifyService $twilio
    ): JsonResponse {
        $data = $request->validate([
            'phone' => [
                'required',
                'string',
                'regex:/^\+[1-9][0-9]{7,14}$/',
            ],
            'code' => [
                'required',
                'string',
                'regex:/^[0-9]{4,10}$/',
            ],
        ]);

        $phone = $this->normalizePhone($data['phone']);

        $requestedPhone = $request->session()->get(
            'reservation_otp_phone'
        );

        if ($requestedPhone !== $phone) {
            throw ValidationException::withMessages([
                'phone' => 'This verification request is invalid. Please request another code.',
            ]);
        }

        try {
            $approved = $twilio->checkCode(
                $phone,
                $data['code']
            );
        } catch (Throwable $exception) {
            report($exception);

            throw ValidationException::withMessages([
                'code' => 'The verification code is incorrect, expired, or has already been used.',
            ]);
        }

        if (! $approved) {
            throw ValidationException::withMessages([
                'code' => 'The verification code is incorrect or expired.',
            ]);
        }

        $request->session()->forget(
            'reservation_otp_phone'
        );

        $request->session()->put(
            'reservation_verified_phone',
            $phone
        );

        return response()->json([
            'message' => 'Your phone number has been verified successfully.',
            'identity' => [
                'phone' => $phone,
                'masked_phone' => $this->maskPhone($phone),
                'verified' => true,
            ],
        ]);
    }

    public function status(Request $request): JsonResponse
    {
        $phone = $request->session()->get(
            'reservation_verified_phone'
        );

        return response()->json([
            'verified' => filled($phone),
            'identity' => $phone
                ? [
                    'phone' => $phone,
                    'masked_phone' => $this->maskPhone($phone),
                ]
                : null,
        ]);
    }

    public function signOut(Request $request): JsonResponse
    {
        $request->session()->forget([
            'reservation_otp_phone',
            'reservation_verified_phone',
        ]);

        return response()->json([
            'message' => 'You have been signed out.',
        ]);
    }

    private function normalizePhone(string $phone): string
    {
        return preg_replace(
            '/[\s\-\(\)]/',
            '',
            trim($phone)
        );
    }

    private function maskPhone(string $phone): string
    {
        return str_repeat(
            '*',
            max(strlen($phone) - 4, 0)
        ).substr($phone, -4);
    }

    private function twilioErrorMessage(
        Throwable $exception
    ): string {
        $message = $exception->getMessage();

        if (str_contains($message, 'Geo-Permissions')) {
            return 'SMS verification is disabled for this country in Twilio Geo Permissions.';
        }

        if (str_contains($message, 'Could not resolve host')) {
            return 'The server could not connect to Twilio. Please check the internet or DNS connection.';
        }

        return 'The verification code could not be sent. Please check the phone number and try again.';
    }
}