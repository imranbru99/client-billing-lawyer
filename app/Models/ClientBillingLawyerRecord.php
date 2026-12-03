<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClientBillingLawyerRecord extends Model
{
    protected $table = 'b0602_record';

    protected $fillable = ['matter_code', 'client_name', 'money_amount', 'window_end', 'tax_amount', 'source_name'];

    protected $casts = ['money_amount' => 'decimal:2', 'window_end' => 'datetime', 'tax_amount' => 'decimal:2'];
}
