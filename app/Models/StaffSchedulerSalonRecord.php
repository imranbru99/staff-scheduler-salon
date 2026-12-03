<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StaffSchedulerSalonRecord extends Model
{
    protected $table = 'b0684_record';

    protected $fillable = ['service_name', 'stylist_name', 'retail_added', 'reference_code', 'due_on', 'external_ref'];

    protected $casts = ['retail_added' => 'boolean', 'due_on' => 'date'];
}
