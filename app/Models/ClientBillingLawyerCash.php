<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClientBillingLawyerCash extends Model
{
    protected $table = 'b0602_cash';

    protected $fillable = ['money_title', 'net_amount', 'money_state', 'reference_code', 'chase_on', 'receipt_sent'];

    protected $casts = ['net_amount' => 'decimal:2', 'chase_on' => 'date', 'receipt_sent' => 'boolean'];
}
