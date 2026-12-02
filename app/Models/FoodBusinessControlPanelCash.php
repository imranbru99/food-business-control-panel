<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FoodBusinessControlPanelCash extends Model
{
    protected $table = 'b0150_cash';

    protected $fillable = ['money_title', 'paid_amount', 'method_name', 'chase_on', 'late_fee', 'money_note'];

    protected $casts = ['paid_amount' => 'decimal:2', 'chase_on' => 'date', 'late_fee' => 'decimal:2'];
}
