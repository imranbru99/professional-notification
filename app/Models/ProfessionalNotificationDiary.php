<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProfessionalNotificationDiary extends Model
{
    protected $table = 'b0621_diary';

    protected $fillable = ['owner_name', 'severity', 'next_step', 'diary_note', 'happened_on', 'happened_at'];

    protected $casts = ['happened_on' => 'date', 'happened_at' => 'datetime'];
}
