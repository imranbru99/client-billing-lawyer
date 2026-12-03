<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClientBillingLawyerCrew extends Model
{
    protected $table = 'b0602_crew';

    protected $fillable = ['crew_name', 'hired_on', 'hours_week', 'skill_name', 'crew_note', 'emergency_name'];

    protected $casts = ['hired_on' => 'date'];
}
