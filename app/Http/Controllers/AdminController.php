<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\CounselingSession;
use App\Models\User;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function index()
    {
        return view('admin.index', [
            'stats' => [
                'mahasiswa' => User::where('role', 'mahasiswa')->count(),
                'konselor'  => User::where('role', 'konselor')->count(),
                'eskalasi'  => CounselingSession::where('status', 'escalated')->count(),
                'jadwal'    => Appointment::where('status', 'pending')->count(),
            ],
            'counselors' => User::where('role', 'konselor')->get(),
            'students'   => User::where('role', 'mahasiswa')->withCount('appointments')->latest()->get(),
        ]);
    }

    public function storeCounselor(Request $request)
    {
        $data = $request->validate([
            'name'           => 'required|string|max:100',
            'email'          => 'required|email|unique:users,email',
            'password'       => 'required|string|min:8',
            'specialization' => 'nullable|string|max:100',
        ]);

        User::forceCreate($data + ['role' => 'konselor']);

        return back()->with('status', 'Konselor baru ditambahkan.');
    }

    public function destroyCounselor(User $user)
    {
        abort_unless($user->role === 'konselor', 404);
        $user->delete();

        return back()->with('status', 'Konselor dihapus.');
    }
}