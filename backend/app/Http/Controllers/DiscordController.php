<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DiscordController extends Controller
{
    public function getProfile($id)
    {
        $token = env('DISCORD_BOT_TOKEN');

        if (!$token) {
            return response()->json(['error' => 'Bot token belum dikonfigurasi di server.'], 500);
        }

        // Request ke API v10 Discord dengan Header Authorization menggunakan HTTP Client Laravel
        $response = \Illuminate\Support\Facades\Http::withHeaders([
            'Authorization' => 'Bot ' . $token,
        ])->get("https://discord.com/api/v10/users/{$id}");

        // Handle success
        if ($response->successful()) {
            return response()->json($response->json());
        }

        // Handle error (User tidak ditemukan atau ID tidak valid)
        if ($response->status() === 404 || $response->status() === 400) {
            return response()->json(['error' => 'User Discord tidak ditemukan atau ID tidak valid.'], 404);
        }

        return response()->json([
            'error' => 'Gagal mengambil data dari Discord API.',
            'status' => $response->status(),
            'discord_msg' => $response->json()
        ], $response->status());
    }
}
