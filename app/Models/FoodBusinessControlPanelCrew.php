<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FoodBusinessControlPanelCrew extends Model
{
    protected $table = 'b0150_crew';

    protected $fillable = ['crew_name', 'active_crew', 'skill_name', 'overtime_ok', 'crew_note', 'language_name'];

    protected $casts = ['active_crew' => 'boolean', 'overtime_ok' => 'boolean'];
}
