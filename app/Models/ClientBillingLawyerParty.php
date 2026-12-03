<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClientBillingLawyerParty extends Model
{
    protected $table = 'b0602_party';

    protected $fillable = ['account_name', 'contact_name', 'reference_code', 'opened_on', 'handler_name', 'sequence_no'];

    protected $casts = ['opened_on' => 'date'];
}
