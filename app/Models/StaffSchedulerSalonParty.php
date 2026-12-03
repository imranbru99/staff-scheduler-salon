<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StaffSchedulerSalonParty extends Model
{
    protected $table = 'b0684_party';

    protected $fillable = ['account_name', 'contact_name', 'owner_name', 'handler_name', 'tax_amount', 'balance_due'];

    protected $casts = ['tax_amount' => 'decimal:2', 'balance_due' => 'decimal:2'];
}
