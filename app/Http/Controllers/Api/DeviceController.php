<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\DeviceToken;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class DeviceController extends Controller
{
    public function store(Request $request): JsonResponse
    {
        $data = $request->validate(['token' => 'required|string|max:512']);

        // Si el teléfono cambia de cuenta, el token pasa al nuevo miembro
        DeviceToken::updateOrCreate(
            ['token' => $data['token']],
            ['member_id' => $request->attributes->get('member')->id],
        );

        return response()->json(['ok' => true]);
    }

    public function destroy(Request $request): Response
    {
        $data = $request->validate(['token' => 'required|string|max:512']);

        $request->attributes->get('member')->deviceTokens()->where('token', $data['token'])->delete();

        return response()->noContent();
    }
}
