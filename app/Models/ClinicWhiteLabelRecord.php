<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClinicWhiteLabelRecord extends Model
{
    protected $table = 'b0328_record';

    protected $fillable = ['chart_no', 'clinician_name', 'fee_amount', 'priority_band', 'location_name', 'renewal_on'];

    protected $casts = ['fee_amount' => 'decimal:2', 'renewal_on' => 'date'];
}
