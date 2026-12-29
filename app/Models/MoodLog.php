<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MoodLog extends Model {
    protected $fillable = ['user_id','mood','note','logged_on'];
    protected $casts = ['logged_on' => 'date'];
}