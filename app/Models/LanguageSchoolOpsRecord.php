<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LanguageSchoolOpsRecord extends Model
{
    protected $table = 'b0861_record';

    protected $fillable = ['job_title', 'booked_for', 'charge_amt', 'due_on', 'approved_flag', 'sequence_no'];

    protected $casts = ['booked_for' => 'datetime', 'charge_amt' => 'decimal:2', 'due_on' => 'date', 'approved_flag' => 'boolean'];
}
