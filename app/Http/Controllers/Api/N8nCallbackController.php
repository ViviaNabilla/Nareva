<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\CounselingSession;
use Illuminate\Http\Request;

class N8nCallbackController extends Controller
{
    public function escalate(Request $request)
    {
        $data = $request->validate([
            'session_id' => 'required|uuid',
            'reason'     => 'nullable|string|max:255',
        ]);

        CounselingSession::where('uuid', $data['session_id'])->firstOrFail()
            ->update([
                'status' => 'escalated',
                'escalation_reason' => $data['reason'] ?? 'Diminta AI Agent',
            ]);

        return response()->json(['ok' => true]);
    }
}