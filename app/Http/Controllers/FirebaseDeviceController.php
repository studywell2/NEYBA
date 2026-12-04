<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class FirebaseDeviceController extends Controller
{
    /**
     * Store or update the authenticated user's Firebase device token.
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'token' => ['required', 'string', 'max:4096'],
            'platform' => ['nullable', 'string', 'in:web'],
        ]);

        $request->user()->firebaseDevices()->updateOrCreate(
            ['token' => $validated['token']],
            ['platform' => $validated['platform'] ?? 'web']
        );

        return response()->json([
            'success' => true,
            'message' => 'Device registered successfully.',
        ]);
    }
}