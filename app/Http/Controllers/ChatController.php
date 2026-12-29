<?php
namespace App\Http\Controllers;

use App\Models\CounselingSession;
use App\Services\N8nService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ChatController extends Controller
{
    public function index(Request $request)
    {
        $session = CounselingSession::where('user_id', $request->user()->id)
            ->whereIn('status', ['ai', 'escalated'])->latest()->first()
            ?? CounselingSession::create(['uuid' => (string) Str::uuid(), 'user_id' => $request->user()->id]);

        return view('chat.index', [
            'session'  => $session,
            'messages' => $session->messages()->oldest()->get(),
        ]);
    }

    public function send(Request $request, N8nService $n8n)
    {
        $data = $request->validate([
            'session_uuid' => 'required|uuid',
            'message'      => 'required|string|max:2000',
        ]);

        $session = CounselingSession::where('uuid', $data['session_uuid'])
            ->where('user_id', $request->user()->id)->firstOrFail();

        // Lapisan pengaman tambahan: deteksi kata krisis di sisi Laravel
        $keywordCrisis = (bool) preg_match(
            '/bunuh diri|mengakhiri hidup|ingin mati|pengen mati|menyakiti diri|self.?harm|suicide/i',
            $data['message']
        );

        $session->messages()->create(['sender' => 'user', 'body' => $data['message'], 'is_crisis' => $keywordCrisis]);

        if ($session->status === 'escalated') {
        // Konselor sudah menangani: cukup simpan pesan, tanpa balasan otomatis
        if ($session->counselor_id) {
            return response()->json(['reply' => null, 'crisis' => false]);
        }

        return response()->json([
            'reply' => 'Ceritamu sudah diteruskan ke konselor sebaya. Mohon tunggu ya, kamu tidak sendirian. 💛',
            'crisis' => false, 'ai_message_id' => $session->messages()->max('id'),
        ]);
    }

        try {
            $result = $n8n->chat($session->uuid, $data['message'], $request->user()->name);
        } catch (\Throwable $e) {
            report($e);
            return response()->json([
                'reply' => 'Nareva lagi sibuk nih. Coba lagi sebentar, atau jadwalkan sesi dengan konselor.',
                'crisis' => $keywordCrisis,
            ], 503);
        }

        $crisis = $result['crisis'] || $keywordCrisis;

        $ai = $session->messages()->create([
            'sender' => 'ai', 'body' => $result['reply'], 'is_crisis' => $crisis,
        ]);

        if ($crisis) {
            $session->update(['status' => 'escalated', 'escalation_reason' => 'Terdeteksi risiko krisis']);
        }

        return response()->json(['reply' => $result['reply'], 'crisis' => $crisis, 'ai_message_id' => $ai->id]);
    }

    // Polling balasan konselor
    public function poll(Request $request)
    {
        $session = CounselingSession::where('uuid', $request->query('session_uuid'))
            ->where('user_id', $request->user()->id)->firstOrFail();

        return $session->messages()
            ->where('sender', 'counselor')
            ->where('id', '>', (int) $request->query('after', 0))
            ->oldest()->get(['id', 'body']);
    }
}