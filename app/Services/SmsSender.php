<?php

namespace App\Services;

use Vonage\Client;
use Vonage\Client\Credentials\Basic;
use Vonage\SMS\Message\SMS;

class SmsSender
{
    public function send(string $phone, string $message): void
    {
        $key    = env('VONAGE_KEY');
        $secret = env('VONAGE_SECRET');
        $from   = env('VONAGE_FROM', 'Hunimalis');

        if (!$key || !$secret) {
            \Log::error("Vonage: VONAGE_KEY / VONAGE_SECRET manquants.");
            return;
        }

        $client = new Client(new Basic($key, $secret));

        $response = $client->sms()->send(new SMS($phone, $from, $message));
        $msg = $response->current();
            
        $status = method_exists($msg, 'getStatus') ? $msg->getStatus() : null;
        $messageId = method_exists($msg, 'getMessageId') ? $msg->getMessageId() : null;
            
        // Certaines versions exposent les infos via toArray()
        $raw = method_exists($msg, 'toArray') ? $msg->toArray() : null;
            
        \Log::info("Vonage SMS to={$phone} status=" . var_export($status, true) . " messageId=" . var_export($messageId, true) . " raw=" . json_encode($raw));

    }
}
