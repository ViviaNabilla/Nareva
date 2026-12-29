<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Message extends Model {
    protected $fillable = ['counseling_session_id','sender','body','is_crisis'];
    public function counselingSession() { return $this->belongsTo(CounselingSession::class); }
}