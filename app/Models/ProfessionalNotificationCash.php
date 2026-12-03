<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProfessionalNotificationCash extends Model
{
    protected $table = 'b0621_cash';

    protected $fillable = ['money_title', 'paid_amount', 'method_name', 'chase_on', 'late_fee', 'approved_flag'];

    protected $casts = ['paid_amount' => 'decimal:2', 'chase_on' => 'date', 'late_fee' => 'decimal:2', 'approved_flag' => 'boolean'];
}
