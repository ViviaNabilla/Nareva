<?php
namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\CounselingSession;
use Illuminate\Http\Request;

class CounselorController extends Controller
{
    public function index(Request $request)
    {
        $me = $request->user()->id;

        return view('counselor.index', [
            // antrean umum: eskalasi yang belum diambil konselor mana pun
            'queue' => CounselingSession::with('user')
                ->where('status', 'escalated')->whereNull('counselor_id')->latest('updated_at')->get(),
            // sesi milik konselor yang sedang login
            'mySessions' => CounselingSession::with('user')
                ->where('counselor_id', $me)->latest('updated_at')->get(),
            // jadwal pending: belum ada konselor, atau milik saya
            'pending' => Appointment::with('user')->where('status', 'pending')
                ->where(fn ($q) => $q->whereNull('counselor_id')->orWhere('counselor_id', $me))
                ->orderBy('scheduled_at')->get(),
            // jadwal milik saya: yang belum selesai di atas, yang sudah selesai di bawah
            'confirmed' => Appointment::with('user')
                ->whereIn('status', ['confirmed', 'completed'])
                ->where('counselor_id', $me)
                ->orderByRaw("status = 'completed'")
                ->orderBy('scheduled_at')->get(),
        ]);
    }

    public function show(CounselingSession $counselingSession)
    {
        return view('counselor.show', [
            'session'  => $counselingSession->load('user'),
            'messages' => $counselingSession->messages()->oldest()->get(),
        ]);
    }

    public function reply(Request $request, CounselingSession $counselingSession)
    {
        $data = $request->validate(['body' => 'required|string|max:2000']);
        $counselingSession->messages()->create(['sender' => 'counselor', 'body' => $data['body']]);
        $counselingSession->update(['counselor_id' => $request->user()->id]);

        return back();
    }

    public function close(CounselingSession $counselingSession)
    {
        $counselingSession->update(['status' => 'closed']);
        return redirect()->route('counselor.index')->with('status', 'Sesi ditutup.');
    }

    public function confirm(Request $request, Appointment $appointment)
    {
        $appointment->update(['status' => 'confirmed', 'counselor_id' => $request->user()->id]);
        return back()->with('status', 'Jadwal dikonfirmasi.');
    }

    public function complete(Request $request, Appointment $appointment)
    {
        // hanya konselor pemilik jadwal yang boleh menandai selesai
        abort_unless($appointment->counselor_id === $request->user()->id, 403);

        $appointment->update(['status' => 'completed']);
        return back()->with('status', 'Jadwal ditandai selesai.');
    }
}