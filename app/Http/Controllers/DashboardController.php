<?php
namespace App\Http\Controllers;

use App\Models\Message;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        if ($user->role === 'admin') {
        return redirect()->route('admin.index');
    }
    if ($user->role === 'konselor') {
        return redirect()->route('counselor.index');
    }

        return view('dashboard', [
            'moods' => $user->moodLogs()->orderByDesc('logged_on')->take(7)->get()->reverse()->values(),
            'todayMood' => $user->moodLogs()->whereDate('logged_on', today())->first(),
            'nextAppointment' => $user->appointments()
                ->where('scheduled_at', '>=', now())
                ->whereIn('status', ['pending', 'confirmed'])
                ->orderBy('scheduled_at')->first(),
            'chatCount' => Message::where('sender', 'user')
                ->whereHas('counselingSession', fn ($q) => $q->where('user_id', $user->id))->count(),
        ]);
    }
}