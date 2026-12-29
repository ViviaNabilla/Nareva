<?php
namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\CounselingSession;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AppointmentController extends Controller
{
    public function index(Request $request)
    {
        return view('appointments.index', [
            'appointments' => $request->user()->appointments()->latest('scheduled_at')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'scheduled_at' => 'required|date|after:now',
            'topic'        => 'required|string|max:150',
        ]);

        $request->user()->appointments()->create($data);

        // Deteksi kata krisis pada topik janji
        $crisis = (bool) preg_match(
            '/bunuh diri|mengakhiri hidup|ingin mati|pengen mati|menyakiti diri|self.?harm|suicide/i',
            $data['topic']
        );

        if ($crisis) {
            $session = CounselingSession::create([
                'uuid'              => (string) Str::uuid(),
                'user_id'           => $request->user()->id,
                'status'            => 'escalated',
                'escalation_reason' => 'Topik jadwal berisi indikasi krisis: ' . $data['topic'],
            ]);

            // Pesan awal supaya konselor langsung punya konteks
            $session->messages()->create([
                'sender'    => 'user',
                'body'      => 'Topik janji konseling: ' . $data['topic'],
                'is_crisis' => true,
            ]);

            return back()->with('status', 'Kami peduli padamu. Konselor akan segera menghubungimu. Jika darurat, hubungi 119 ext. 8.');
        }

        return back()->with('status', 'Permintaan jadwal terkirim. Menunggu konfirmasi konselor.');
    }

    public function destroy(Request $request, Appointment $appointment)
    {
        abort_unless($appointment->user_id === $request->user()->id, 403);
        $appointment->update(['status' => 'cancelled']);

        return back()->with('status', 'Jadwal dibatalkan.');
    }
}