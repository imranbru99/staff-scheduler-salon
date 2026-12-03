<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StaffSchedulerSalonDiary extends Model
{
    protected $table = 'b0684_diary';

    protected $fillable = ['location_name', 'follow_up_on', 'entry_body', 'witness_name', 'cost_impact', 'happened_on'];

    protected $casts = ['follow_up_on' => 'date', 'cost_impact' => 'decimal:2', 'happened_on' => 'date'];
}
