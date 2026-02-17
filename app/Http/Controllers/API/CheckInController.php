<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Services\EventService;
use App\Services\QRCodeService;
use Illuminate\Http\Request;

class CheckInController extends Controller
{
    private EventService $eventService;
    private QRCodeService $qrCodeService;

    public function __construct(EventService $eventService, QRCodeService $qrCodeService)
    {
        $this->eventService = $eventService;
        $this->qrCodeService = $qrCodeService;
    }

    public function checkIn(Request $request)
    {
        $request->validate([
            'qr_data' => 'required|string',
        ]);

        $validation = $this->qrCodeService->validateQRData($request->qr_data);

        if (!$validation) {
            return response()->json(['message' => 'Invalid QR code'], 400);
        }

        try {
            $this->eventService->checkIn($validation['registration']);
            
            return response()->json([
                'message' => 'Checked in successfully',
                'registration' => $validation['registration']->fresh()->load(['user', 'event']),
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => $e->getMessage()
            ], $e->getCode() ?: 400);
        }
    }

    public function checkOut(Request $request)
    {
        $request->validate([
            'qr_data' => 'required|string',
        ]);

        $validation = $this->qrCodeService->validateQRData($request->qr_data);

        if (!$validation) {
            return response()->json(['message' => 'Invalid QR code'], 400);
        }

        try {
            $this->eventService->checkOut($validation['registration']);
            
            return response()->json([
                'message' => 'Checked out successfully',
                'registration' => $validation['registration']->fresh()->load(['user', 'event']),
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => $e->getMessage()
            ], $e->getCode() ?: 400);
        }
    }
}
