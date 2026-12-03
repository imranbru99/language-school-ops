<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LanguageSchoolOpsCash extends Model
{
    protected $table = 'b0861_cash';

    protected $fillable = ['currency_code', 'money_note', 'due_on', 'paid_amount', 'method_name', 'chase_on'];

    protected $casts = ['due_on' => 'date', 'paid_amount' => 'decimal:2', 'chase_on' => 'date'];
}
