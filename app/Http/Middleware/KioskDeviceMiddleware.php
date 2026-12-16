php -l .\app\Http\Middleware\KioskDeviceMiddleware.php
<?php

namespace App\Http\Middleware;

use App\Models\KioskDevice;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class KioskDeviceMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        $deviceCode = trim((string) $request->header('X-Kiosk-Code', ''));
        $plainToken = trim((string) $request->bearerToken());

        if ($deviceCode === '' || $plainToken === '') {
            return response()->json([
                'status' => false,
                'message' => 'Identitas perangkat kiosk tidak lengkap.',
            ], 401);
        }

        $device = KioskDevice::with('location')
            ->where('device_code', $deviceCode)
            ->first();

        if (
            !$device ||
            !hash_equals(
                (string) $device->device_token,
                hash('sha256', $plainToken)
            )
        ) {
            return response()->json([
                'status' => false,
                'message' => 'Autentikasi perangkat kiosk gagal.',
            ], 401);
        }

        if (!$device->isActive()) {
            return response()->json([
                'status' => false,
                'message' => 'Perangkat kiosk telah dinonaktifkan.',
            ], 403);
        }

        $location = $device->location;

        if (
            !$location ||
            strtolower(trim((string) $location->status)) !== 'active'
        ) {
            return response()->json([
                'status' => false,
                'message' => 'Lokasi perangkat kiosk tidak aktif.',
            ], 403);
        }

        $request->attributes->set('kiosk_device', $device);
        $request->attributes->set('kiosk_location', $location);

        $device->forceFill([
            'last_seen_at' => now(),
        ])->save();

        return $next($request);
    }
}
