<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClinicWhiteLabelParty extends Model
{
    protected $table = 'b0328_party';

    protected $fillable = ['patient_name', 'chart_no', 'visit_count', 'next_visit', 'due_on', 'approved_flag'];

    protected $casts = ['next_visit' => 'date', 'due_on' => 'date', 'approved_flag' => 'boolean'];
}
