<?php
namespace App\Http\Controllers;

use App\Models\MoodLog;
use Illuminate\Http\Request;

class MoodController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate(['mood' => 'required|integer|between:1,5', 'note' => 'nullable|string|max:150']);

        MoodLog::updateOrCreate(
            ['user_id' => $request->user()->id, 'logged_on' => today()->toDateString()],
            $data
        );

        return back()->with('status', 'Mood hari ini tersimpan 💛');
    }
}