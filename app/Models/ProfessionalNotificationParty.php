<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProfessionalNotificationParty extends Model
{
    protected $table = 'b0621_party';

    protected $fillable = ['account_name', 'contact_name', 'reference_code', 'channel_name', 'window_start', 'renewal_on'];

    protected $casts = ['window_start' => 'datetime', 'renewal_on' => 'date'];
}
