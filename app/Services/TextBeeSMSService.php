<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class TextBeeSMSService
{
    protected $apiKey;
    protected $baseUrl;
    protected $deviceId;
    protected $simSlot;
    protected $verifySsl;
    protected $caBundle;
    protected $authStyle;

    public function __construct()
    {
        $this->apiKey    = config('services.textbee.api_key');
        // Base URL should be like: https://api.textbee.dev/api/v1 (no trailing slash)
        $this->baseUrl   = rtrim(config('services.textbee.base_url'), '/');
        $this->deviceId  = config('services.textbee.device_id');
        $this->simSlot   = (int) config('services.textbee.sim_slot', 1);
        $this->verifySsl = (bool) config('services.textbee.verify_ssl', true);
        $this->caBundle  = config('services.textbee.ca_bundle');
        $this->authStyle = config('services.textbee.auth_style', 'both'); // bearer | x-api-key | both
    }

    public function sendSMS(string $to, string $message): array
    {
        // Build verify option: bool or path to CA bundle
        $verifyOption = $this->verifySsl;
        if ($this->verifySsl && !empty($this->caBundle)) {
            $verifyOption = $this->caBundle;
        }

        // TextBee API (per dashboard docs) uses:
        // POST {BASE_URL}/gateway/devices/{DEVICE_ID}/send-sms
        // Body: { recipients: ["+63..."], message: "..." }
        $endpoint = $this->baseUrl . '/gateway/devices/' . $this->deviceId . '/send-sms';

        // Normalize phone (PHL): 0917xxxxxxx -> +63917xxxxxxx, 9xxxxxxxxx -> +639xxxxxxxxx
        $normalizedTo = $this->normalizePhone($to);

        $payload = [
            'recipients' => [$normalizedTo],
            'message'    => $message,
        ];

        // Build headers based on auth style
        $headers = [
            'Content-Type' => 'application/json',
            'Accept'       => 'application/json',
        ];
        switch (strtolower((string) $this->authStyle)) {
            case 'bearer':
                $headers['Authorization'] = 'Bearer ' . $this->apiKey;
                break;
            case 'x-api-key':
                $headers['X-API-KEY'] = $this->apiKey;
                break;
            case 'both':
            default:
                $headers['Authorization'] = 'Bearer ' . $this->apiKey;
                $headers['X-API-KEY']     = $this->apiKey;
                break;
        }

        $response = Http::withOptions([
                'verify' => $verifyOption,
            ])
            ->withHeaders($headers)
            ->post($endpoint, $payload);

        if ($response->failed()) {
            try {
                Log::error('TextBee SMS send failed', [
                    'url'        => $endpoint,
                    'status'     => $response->status(),
                    'body'       => $response->body(),
                    'json'       => $response->json(),
                    'recipients' => ['***' . substr($normalizedTo, -4)],
                    'auth_style' => $this->authStyle,
                ]);
            } catch (\Throwable $e) {
                // Avoid throwing from logger
            }
        }

        return [
            'status'   => $response->status(),
            'success'  => $response->successful(),
            'json'     => $response->json(),
            'body'     => $response->body(),
        ];
    }

    private function normalizePhone(string $to): string
    {
        $digits = preg_replace('/\D+/', '', $to);
        if (!$digits) return $to;
        // Already with country code +63
        if (strpos($to, '+') === 0) {
            return $to;
        }
        // 09xxxxxxxxx -> +63 + 9xxxxxxxxx
        if (strlen($digits) === 11 && strpos($digits, '09') === 0) {
            return '+63' . substr($digits, 1);
        }
        // 9xxxxxxxxx -> +639xxxxxxxxx
        if (strlen($digits) === 10 && strpos($digits, '9') === 0) {
            return '+63' . $digits;
        }
        // 63xxxxxxxxxx -> +63xxxxxxxxxx
        if (strlen($digits) === 12 && strpos($digits, '63') === 0) {
            return '+' . $digits;
        }
        return $to;
    }
}

