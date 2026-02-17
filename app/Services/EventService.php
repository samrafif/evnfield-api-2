<?php

namespace App\Services;

use App\Models\Event;
use App\Models\Registration;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class EventService
{
    private QRCodeService $qrCodeService;

    public function __construct(QRCodeService $qrCodeService)
    {
        $this->qrCodeService = $qrCodeService;
    }

    public function registerUser(Event $event, User $user): Registration
    {
        if ($event->isFull()) {
            throw new \Exception('Event is full', 409);
        }

        if ($this->isUserRegistered($event, $user)) {
            throw new \Exception('User already registered', 409);
        }

        return DB::transaction(function () use ($event, $user) {
            $nonce = $this->qrCodeService->generateSecureNonce($user->id, $event->id);
            
            $registration = Registration::create([
                'event_id' => $event->id,
                'user_id' => $user->id,
                'ticket_nonce' => $nonce,
            ]);

            $event->increment('current_attendees');

            return $registration;
        });
    }

    public function isUserRegistered(Event $event, User $user): bool
    {
        return Registration::where('event_id', $event->id)
            ->where('user_id', $user->id)
            ->exists();
    }

    public function checkIn(Registration $registration): void
    {
        if (!$registration->event->isOngoing()) {
            throw new \Exception('Event not started or already ended', 409);
        }

        if ($registration->is_inside) {
            throw new \Exception('Already checked in', 409);
        }

        $registration->update([
            'is_inside' => true,
            'last_checkin' => now(),
        ]);
    }

    public function checkOut(Registration $registration): void
    {
        if (!$registration->is_inside) {
            throw new \Exception('Not checked in', 409);
        }

        $registration->update([
            'is_inside' => false,
            'last_checkout' => now(),
        ]);
    }
}
