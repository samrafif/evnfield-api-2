<?php

namespace App\Services;

use App\Models\Registration;

class QRCodeService
{
    private string $serverSecret;

    public function __construct()
    {
        $this->serverSecret = config('evnfield.qr_secret');
    }

    public function generateSecureNonce(int $userId, int $eventId): string
    {
        $data = sprintf('%d:%d:%d', $userId, $eventId, time());
        return hash_hmac('sha256', $data, $this->serverSecret);
    }

    public function generateQRData(Registration $registration): string
    {
        return json_encode([
            'registration_id' => $registration->id,
            'event_id' => $registration->event_id,
            'user_id' => $registration->user_id,
            'nonce' => $registration->ticket_nonce,
        ]);
    }

    public function validateQRData(string $qrData): ?array
    {
        try {
            $data = json_decode($qrData, true);
            
            if (!isset($data['registration_id'], $data['event_id'], $data['user_id'], $data['nonce'])) {
                return null;
            }

            $registration = Registration::where('id', $data['registration_id'])
                ->where('event_id', $data['event_id'])
                ->where('user_id', $data['user_id'])
                ->where('ticket_nonce', $data['nonce'])
                ->first();

            if (!$registration) {
                return null;
            }

            return [
                'registration' => $registration,
                'valid' => true,
            ];
        } catch (\Exception $e) {
            return null;
        }
    }
}
