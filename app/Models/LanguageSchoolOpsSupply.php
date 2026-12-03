<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LanguageSchoolOpsSupply extends Model
{
    protected $table = 'b0861_supply';

    protected $fillable = ['tax_number', 'last_cost', 'lead_days', 'next_delivery', 'min_order', 'contract_until'];

    protected $casts = ['last_cost' => 'decimal:2', 'next_delivery' => 'date', 'contract_until' => 'date'];
}
