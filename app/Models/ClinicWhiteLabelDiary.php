<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClinicWhiteLabelDiary extends Model
{
    protected $table = 'b0328_diary';

    protected $fillable = ['witness_name', 'minutes_spent', 'public_flag', 'next_step', 'happened_at', 'entry_body'];

    protected $casts = ['public_flag' => 'boolean', 'happened_at' => 'datetime'];
}
