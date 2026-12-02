<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FoodBusinessControlPanelParty extends Model
{
    protected $table = 'b0150_party';

    protected $fillable = ['guest_name', 'favourite_dish', 'cover_count', 'contact_name', 'account_note', 'source_name'];

    protected $casts = [];
}
