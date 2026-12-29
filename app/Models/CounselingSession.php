<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CounselingSession extends Model {
    protected $fillable = ['uuid','user_id','counselor_id','status','escalation_reason'];
    public function messages() { return $this->hasMany(Message::class); }
    public function user() { return $this->belongsTo(User::class); }
}