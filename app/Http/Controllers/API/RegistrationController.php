<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Services\EventService;
use App\Services\QRCodeService;
use Illuminate\Http\Request;

class RegistrationController extends Controller
{
    private EventService $eventService;
    private QRCodeService $qrCodeService;

    public function __construct(EventService $eventService, QRCodeService $qrCodeService)
    {
        $this->eventService = $eventService;
        $this->qrCodeService = $qrCodeService;
    }

    public function register(Request $request, Event $event)
    {
        try {
            $registration = $this->eventService->registerUser($event, $request->user());
            
            return response()->json([
                'message' => 'Successfully registered',
                'registration' => $registration->load('event'),
                'qr_data' => $this->qrCodeService->generateQRData($registration),
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'message' => $e->getMessage()
            ], $e->getCode() ?: 400);
        }
    }

    public function attendees(Request $request, Event $event)
    {
        if ($event->organizer_id !== $request->user()->id && !$request->user()->isAdmin()) {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        $attendees = $event->registrations()
            ->with('user')
            ->get();

        return response()->json($attendees);
    }

    public function myRegistrations(Request $request)
    {
        $registrations = $request->user()
            ->registrations()
            ->with(['event.venue'])
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json($registrations);
    }

    public function getQRCode(Request $request, Event $event)
    {
        $registration = $event->registrations()
            ->where('user_id', $request->user()->id)
            ->first();

        if (!$registration) {
            return response()->json(['message' => 'Not registered for this event'], 404);
        }

        return response()->json([
            'qr_data' => $this->qrCodeService->generateQRData($registration),
            'registration' => $registration,
        ]);
    }
}
