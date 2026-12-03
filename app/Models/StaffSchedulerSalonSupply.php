<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StaffSchedulerSalonSupply extends Model
{
    protected $table = 'b0684_supply';

    protected $fillable = ['item_name', 'pack_qty', 'preferred', 'contract_until', 'warehouse_name', 'supply_note'];

    protected $casts = ['preferred' => 'boolean', 'contract_until' => 'date'];
}
