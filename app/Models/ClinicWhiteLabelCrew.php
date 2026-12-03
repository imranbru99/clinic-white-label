<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClinicWhiteLabelCrew extends Model
{
    protected $table = 'b0328_crew';

    protected $fillable = ['emergency_name', 'shift_name', 'hired_on', 'active_crew', 'review_on', 'overtime_ok'];

    protected $casts = ['hired_on' => 'date', 'active_crew' => 'boolean', 'review_on' => 'date', 'overtime_ok' => 'boolean'];
}
