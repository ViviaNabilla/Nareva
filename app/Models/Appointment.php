<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Appointment extends Model {
    protected $fillable = ['user_id','counselor_id','scheduled_at','topic','status'];
    protected $casts = ['scheduled_at' => 'datetime'];
    public function user() { return $this->belongsTo(User::class); }
}