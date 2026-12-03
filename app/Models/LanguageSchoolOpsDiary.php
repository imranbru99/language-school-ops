<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LanguageSchoolOpsDiary extends Model
{
    protected $table = 'b0861_diary';

    protected $fillable = ['location_name', 'follow_up_on', 'witness_name', 'attachment_ref', 'public_flag', 'diary_note'];

    protected $casts = ['follow_up_on' => 'date', 'public_flag' => 'boolean'];
}
