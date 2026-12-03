<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LanguageSchoolOpsParty extends Model
{
    protected $table = 'b0861_party';

    protected $fillable = ['account_name', 'contact_name', 'window_start', 'window_end', 'balance_due', 'source_name'];

    protected $casts = ['window_start' => 'datetime', 'window_end' => 'datetime', 'balance_due' => 'decimal:2'];
}
