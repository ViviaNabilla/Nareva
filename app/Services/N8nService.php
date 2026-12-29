<?php
namespace App\Services;

use Illuminate\Support\Facades\Http;

class N8nService
{
    public function chat(string $sessionId, string $message, string $userName): array
    {
        $res = Http::timeout(90)
            ->withHeaders(['X-Api-Key' => config('services.n8n.secret')])
            ->post(config('services.n8n.webhook_url'), [
                'session_id' => $sessionId,
                'message'    => $message,
                'user_name'  => $userName,
            ])->throw();

        return [
            'reply'  => $res->json('reply', 'Maaf, aku lagi nggak bisa merespons.'),
            'crisis' => (bool) $res->json('crisis', false),
        ];
    }
}