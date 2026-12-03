<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LanguageSchoolOpsCrew extends Model
{
    protected $table = 'b0861_crew';

    protected $fillable = ['skill_name', 'overtime_ok', 'badge_code', 'language_name', 'hourly_rate', 'active_crew'];

    protected $casts = ['overtime_ok' => 'boolean', 'hourly_rate' => 'decimal:2', 'active_crew' => 'boolean'];
}
