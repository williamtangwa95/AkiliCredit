<?php

namespace App\Services;

use App\Models\CompanySetting;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class BeemSmsService
{
    /**
     * Format phone number to Beem Africa standard (e.g. 2557XXXXXXXX).
     */
    public static function formatPhoneNumber(?string $phone): ?string
    {
        if (empty($phone)) {
            return null;
        }

        // Strip non-numeric characters
        $clean = preg_replace('/\D/', '', $phone);

        if (str_starts_with($clean, '0')) {
            $clean = '255' . substr($clean, 1);
        } elseif (str_starts_with($clean, '+255')) {
            $clean = substr($clean, 1);
        } elseif (!str_starts_with($clean, '255') && strlen($clean) === 9) {
            $clean = '255' . $clean;
        }

        return $clean;
    }

    /**
     * Send single or multiple SMS messages via Beem Africa API.
     */
    public function sendSms(string|array $recipients, string $message): array
    {
        $setting = CompanySetting::current();
        $apiKey = $setting->beem_api_key ?: config('services.beem.api_key', 'f9bb2791ca9dfc7d');
        $secretKey = $setting->beem_secret_key ?: config('services.beem.secret_key', 'NTRmODgyZGFjODk2Yjg1Mzc4YTFhY2M5MjM4YzUzMTkwYzkxMjQ0M2MwZGQ3ZTlmYmYwYTE1YjE5YjEyNWM2Yg==');
        $senderName = $setting->beem_sender_name ?: 'INFO';

        $recipientList = is_array($recipients) ? $recipients : [$recipients];
        $formattedRecipients = [];

        foreach ($recipientList as $index => $phone) {
            $formatted = self::formatPhoneNumber($phone);
            if ($formatted) {
                $formattedRecipients[] = [
                    'recipient_id' => (string) ($index + 1),
                    'dest_addr' => $formatted,
                ];
            }
        }

        if (empty($formattedRecipients)) {
            return [
                'success' => false,
                'message' => 'No valid recipient phone numbers provided.',
            ];
        }

        try {
            $response = Http::withHeaders([
                'Authorization' => 'Basic ' . base64_encode("{$apiKey}:{$secretKey}"),
                'Content-Type' => 'application/json',
            ])->withoutVerifying()->post('https://apisms.beem.africa/v1/send', [
                'source_addr' => $senderName,
                'encoding' => 0,
                'schedule_time' => '',
                'message' => $message,
                'recipients' => $formattedRecipients,
            ]);

            if ($response->successful()) {
                return [
                    'success' => true,
                    'data' => $response->json(),
                ];
            }

            Log::warning('Beem SMS API Error', [
                'status' => $response->status(),
                'response' => $response->body(),
            ]);

            return [
                'success' => false,
                'message' => 'Beem API Error: ' . $response->body(),
            ];
        } catch (\Throwable $e) {
            Log::error('Beem SMS Dispatch Exception', ['error' => $e->getMessage()]);

            return [
                'success' => false,
                'message' => $e->getMessage(),
            ];
        }
    }
}
