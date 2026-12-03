<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClinicWhiteLabelSupply extends Model
{
    protected $table = 'b0328_supply';

    protected $fillable = ['sku_code', 'next_delivery', 'preferred', 'contract_until', 'supply_note', 'tax_number'];

    protected $casts = ['next_delivery' => 'date', 'preferred' => 'boolean', 'contract_until' => 'date'];
}
