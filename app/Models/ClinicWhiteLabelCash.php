<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClinicWhiteLabelCash extends Model
{
    protected $table = 'b0328_cash';

    protected $fillable = ['currency_code', 'late_fee', 'approved_flag', 'issued_on', 'net_amount', 'chase_on'];

    protected $casts = ['late_fee' => 'decimal:2', 'approved_flag' => 'boolean', 'issued_on' => 'date', 'net_amount' => 'decimal:2', 'chase_on' => 'date'];
}
