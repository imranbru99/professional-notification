<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProfessionalNotificationSupply extends Model
{
    protected $table = 'b0621_supply';

    protected $fillable = ['item_name', 'sku_code', 'pack_qty', 'last_cost', 'supply_note', 'currency_code'];

    protected $casts = ['last_cost' => 'decimal:2'];
}
