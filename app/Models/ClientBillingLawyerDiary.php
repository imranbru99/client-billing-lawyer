<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClientBillingLawyerDiary extends Model
{
    protected $table = 'b0602_diary';

    protected $fillable = ['entry_title', 'closed_flag', 'attachment_ref', 'minutes_spent', 'cost_impact', 'diary_note'];

    protected $casts = ['closed_flag' => 'boolean', 'cost_impact' => 'decimal:2'];
}
