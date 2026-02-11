<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class SmsService
{
    public function envoyerSms(string $numero, string $message): bool
    {
        $apiKey = config('services.vonage.key');
        $apiSecret = config('services.vonage.secret');
        $from = config('services.vonage.from', 'Hunimalis');

        $response = Http::asForm()->post('https://rest.nexmo.com/sms/json', [
            'api_key'    => $apiKey,
            'api_secret' => $apiSecret,
            'to'         => $numero,
            'from'       => $from,
            'text'       => $message,
        ]);

        $data = $response->json();
        Log::info('[VONAGE SMS]', $data);

        return isset($data['messages'][0]['status']) &&
               $data['messages'][0]['status'] === "0";
    }

    public function envoyerSmsValidation(string $numero, string $message): bool
    {
        return $this->envoyerSms($numero, $message);
    }

    public function envoyerSmsRefus(string $numero, string $message): bool
    {
        return $this->envoyerSms($numero, $message);
    }
}