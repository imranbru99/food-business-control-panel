<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FoodBusinessControlPanelRecord extends Model
{
    protected $table = 'b0150_record';

    protected $fillable = ['ticket_no', 'table_code', 'course_name', 'bill_total', 'balance_due', 'external_ref'];

    protected $casts = ['bill_total' => 'decimal:2', 'balance_due' => 'decimal:2'];
}
