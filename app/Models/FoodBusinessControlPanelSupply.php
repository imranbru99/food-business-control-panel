<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FoodBusinessControlPanelSupply extends Model
{
    protected $table = 'b0150_supply';

    protected $fillable = ['item_name', 'sku_code', 'pack_qty', 'last_cost', 'tax_number', 'currency_code'];

    protected $casts = ['last_cost' => 'decimal:2'];
}
