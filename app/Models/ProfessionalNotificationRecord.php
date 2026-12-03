<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProfessionalNotificationRecord extends Model
{
    protected $table = 'b0621_record';

    protected $fillable = ['matter_code', 'client_name', 'window_end', 'approved_flag', 'condition_note', 'renewal_on'];

    protected $casts = ['window_end' => 'datetime', 'approved_flag' => 'boolean', 'renewal_on' => 'date'];
}
