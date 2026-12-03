<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StaffSchedulerSalonCash extends Model
{
    protected $table = 'b0684_cash';

    protected $fillable = ['payer_name', 'due_on', 'net_amount', 'chase_on', 'receipt_sent', 'approved_flag'];

    protected $casts = ['due_on' => 'date', 'net_amount' => 'decimal:2', 'chase_on' => 'date', 'receipt_sent' => 'boolean', 'approved_flag' => 'boolean'];
}
