<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClientBillingLawyerSupply extends Model
{
    protected $table = 'b0602_supply';

    protected $fillable = ['supplier_name', 'lead_days', 'min_order', 'warehouse_name', 'supply_note', 'currency_code'];

    protected $casts = [];
}
